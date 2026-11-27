import OpusScript from 'opusscript';

const samplesPerMillisecond = 24;
const bufferSamples = 60 * samplesPerMillisecond;
export const chunkMilliseconds = 200;
const chunkSamples = chunkMilliseconds * samplesPerMillisecond;

// Each Opus source has its own RTP clock. Align its first packet with the
// output clock, then place subsequent packets by their RTP sample offsets.
export class MeetingAudio {
    #tracks = new Map();
    #started = performance.now();
    #cursor = 0;

    remove(tag) {
        this.#tracks.get(tag)?.decoder.delete();
        this.#tracks.delete(tag);
    }

    reset() {
        for (const tag of this.#tracks.keys()) this.remove(tag);
        this.#started = performance.now();
        this.#cursor = 0;
    }

    append({tag, timestamp, payload}) {
        if (typeof tag !== 'string' || !tag || tag.length > 128 || typeof payload !== 'string' || payload.length > 8192) return;
        const rtpTime = Number(timestamp);
        if (!Number.isSafeInteger(rtpTime) || rtpTime < 0) return;

        const now = Math.floor((performance.now() - this.#started) * samplesPerMillisecond);
        let track = this.#tracks.get(tag);
        if (!track) {
            if (this.#tracks.size >= 128) return;
            track = {decoder: new OpusScript(24000, 1, OpusScript.Application.AUDIO), packets: []};
            this.#tracks.set(tag, track);
        }
        const elapsed = track.rtpTime === undefined ? 0 : (rtpTime - track.rtpTime) | 0;
        if (track.rtpTime !== undefined && elapsed <= 0) return;

        let start = track.start + Math.round(elapsed / 2);
        if (!Number.isFinite(start) || start < this.#cursor || Math.abs(start - now) > 2 * chunkSamples) {
            start = Math.max(now, this.#cursor) + bufferSamples;
            track.packets.length = 0;
        }
        try {
            const pcm = track.decoder.decode(Buffer.from(payload, 'base64'));
            track.packets.push({start, pcm});
            track.start = start;
            track.rtpTime = rtpTime;
            track.lastArrival = now;
        } catch {
            // Corrupt or encrypted media cannot be decoded into speech.
        }
    }

    mix() {
        const now = Math.floor((performance.now() - this.#started) * samplesPerMillisecond);
        if (now - this.#cursor > 3 * chunkSamples) this.#cursor = now - chunkSamples;
        const end = this.#cursor + chunkSamples;
        const sum = new Int32Array(chunkSamples);
        for (const [tag, track] of this.#tracks) {
            while (track.packets.length) {
                const {start, pcm} = track.packets[0];
                if (start >= end) break;
                const packetEnd = start + (pcm.length / 2);
                const first = Math.max(start, this.#cursor);
                const last = Math.min(packetEnd, end);
                for (let sample = first; sample < last; sample++) {
                    sum[sample - this.#cursor] += pcm.readInt16LE((sample - start) * 2);
                }
                if (packetEnd > end) break;
                track.packets.shift();
            }
            if (!track.packets.length && now - (track.lastArrival ?? 0) > 30_000 * samplesPerMillisecond) this.remove(tag);
        }
        this.#cursor = end;
        const result = Buffer.allocUnsafe(chunkSamples * 2);
        for (let i = 0; i < chunkSamples; i++) result.writeInt16LE(Math.min(32767, Math.max(-32768, sum[i])), i * 2);
        return result;
    }
}
