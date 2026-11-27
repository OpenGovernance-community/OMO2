-- The Prosody option replaces the default permission table in stable-11248.
jitsi_default_permissions = {
    livestreaming = true;
    recording = false;
    transcription = true;
    ['outbound-call'] = true;
    ['create-polls'] = true;
    ['send-groupchat'] = true;
    flip = true;
    ['live-translation'] = true;
    ['live-translation-subscribe'] = true;
};
