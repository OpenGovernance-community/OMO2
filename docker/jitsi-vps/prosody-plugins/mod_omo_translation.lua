-- Keep bridge transcription active only while admitted viewers request OMO captions.
local json = require 'util.json';
local hashes = require 'util.hashes';
local get_room_from_jid = module:require('util').get_room_from_jid;
local secret = os.getenv('JWT_APP_SECRET') or '';
local authorization = 'Bearer ' .. hashes.hmac_sha256(secret, 'omo-translation-control-v1', true);
local rooms = {};

local function is_present(room, participant, user)
    local occupant = room:get_occupant_by_nick(room.jid .. '/' .. participant);
    if not occupant then return false; end
    for jid in occupant:each_session() do
        local session = prosody.full_sessions[jid];
        local context = session and session.jitsi_meet_context_user;
        if type(context) == 'table' and context.id == user then return true; end
    end
    return false;
end

local function apply(state, enabled)
    local room = state.room;
    room.jitsiMetadata = room.jitsiMetadata or {};
    local metadata = room.jitsiMetadata;
    metadata.recording = metadata.recording or {};
    if enabled then
        metadata.asyncTranscription = true;
        metadata.recording.isTranscribingEnabled = true;
    else
        metadata.asyncTranscription = state.previous_async;
        -- Clients need an explicit false to restart their P2P negotiation.
        metadata.recording.isTranscribingEnabled = state.previous_transcribing == true;
    end
    module:fire_event('room-metadata-changed', { room = room });
end

local function release_if_empty(state)
    if next(state.leases) == nil then
        rooms[state.room.jid] = nil;
        apply(state, false);
    end
end

local function control(event)
    local credentials = event.request.headers.authorization;
    if #secret < 32 or type(credentials) ~= 'string' or not hashes.equals(credentials, authorization) then return 401; end
    local data = json.decode(event.request.body or '');
    if type(data) ~= 'table' or type(data.room) ~= 'string' or #data.room ~= 36
        or not data.room:match('^omo%-%x+$') or type(data.lease) ~= 'string' or #data.lease ~= 36 then
        return 400;
    end

    local room = get_room_from_jid(data.room .. '@' .. module.host);
    local meeting = room and room._data.meetingId;
    if not meeting or (data.meeting and data.meeting ~= meeting) then return 404; end
    local state = rooms[room.jid];
    if data.action == 'stop' then
        if state and state.leases[data.lease] then
            state.leases[data.lease] = nil;
            release_if_empty(state);
        end
        return 204;
    end
    if data.action ~= 'start' and data.action ~= 'renew' then return 400; end
    if type(data.participant) ~= 'string' or #data.participant ~= 8 or not data.participant:match('^%x+$')
        or type(data.user) ~= 'string' or #data.user ~= 69 or not data.user:match('^user%-%x+$') then
        return 400;
    end
    if not is_present(room, data.participant, data.user) then return 403; end

    if data.action == 'renew' then
        local lease = state and state.leases[data.lease];
        if not lease or lease.participant ~= data.participant or lease.user ~= data.user then return 404; end
        lease.expires = os.time() + 10;
    else
        local first = state == nil;
        if first then
            local metadata = room.jitsiMetadata or {};
            state = { room = room, leases = {}, previous_async = metadata.asyncTranscription,
                previous_transcribing = metadata.recording and metadata.recording.isTranscribingEnabled };
            rooms[room.jid] = state;
        end
        state.leases[data.lease] = { participant = data.participant, user = data.user, expires = os.time() + 10 };
        if first then apply(state, true); end
    end

    event.response.headers.content_type = 'application/json';
    return json.encode({ meeting = meeting });
end

module:depends('http');
module:provides('http', { default_path = '/', route = { ['POST /omo-translation'] = control } });

module:add_timer(1, function()
    local now = os.time();
    for _, state in pairs(rooms) do
        for id, lease in pairs(state.leases) do
            if lease.expires <= now or not is_present(state.room, lease.participant, lease.user) then
                state.leases[id] = nil;
            end
        end
        release_if_empty(state);
    end
    return 1;
end);

module:hook('muc-room-destroyed', function(event)
    rooms[event.room.jid] = nil;
end);
