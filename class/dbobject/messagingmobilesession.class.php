<?php
namespace dbObject;

class MessagingMobileSession extends DbObject
{
    public static function tableName()
    {
        return 'messaging_mobile_session';
    }

    public static function rules()
    {
        return [
            [['IDuser', 'security_version', 'expires_at'], 'required'],
            [['IDuser'], 'fk'],
            [['id', 'security_version'], 'integer'],
            [['code_hash', 'code_challenge', 'token_hash'], 'string'],
            [['expires_at'], 'datetime'],
            [['id'], 'safe'],
        ];
    }

    public static function attributeLabels()
    {
        return [
            'id' => 'ID',
            'IDuser' => 'Compte',
            'security_version' => 'Version de sécurité',
            'code_hash' => 'Empreinte du code',
            'code_challenge' => 'Défi de vérification',
            'token_hash' => 'Empreinte du jeton',
            'expires_at' => 'Expiration',
        ];
    }

    public static function attributeLength()
    {
        return ['code_hash' => 64, 'code_challenge' => 43, 'token_hash' => 64];
    }

    public static function issueCode(User $user, string $challenge): string
    {
        $userId = (int)$user->getId();
        self::execute(
            'DELETE FROM messaging_mobile_session WHERE IDuser = :user_id
             AND (expires_at <= UTC_TIMESTAMP() OR security_version <> :version)',
            ['user_id' => $userId, 'version' => (int)$user->get('security_version')]
        );
        $code = bin2hex(random_bytes(32));
        $session = new self();
        $session->set('IDuser', $userId);
        $session->set('security_version', (int)$user->get('security_version'));
        $session->set('code_hash', hash('sha256', $code));
        $session->set('code_challenge', $challenge);
        $session->set('expires_at', gmdate('Y-m-d H:i:s', time() + 180));
        if (empty($session->save()['status'])) {
            throw new \RuntimeException('Unable to issue a mobile sign-in code.');
        }
        return $code;
    }

    public static function exchange(string $code, string $verifier): ?string
    {
        if (!preg_match('/\A[a-f0-9]{64}\z/', $code) || !preg_match('/\A[A-Za-z0-9._~-]{43,128}\z/', $verifier)) {
            return null;
        }
        $challenge = rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=');
        $token = bin2hex(random_bytes(32));
        // The compare-and-update clears the authorization code in the same statement that creates the session.
        $updated = self::execute(
            'UPDATE messaging_mobile_session session
             INNER JOIN `user` account ON account.id = session.IDuser
             SET session.code_hash = NULL, session.code_challenge = NULL, session.token_hash = :token_hash,
                 session.expires_at = UTC_TIMESTAMP() + INTERVAL 30 DAY
             WHERE session.code_hash = :code_hash AND session.code_challenge = :challenge
               AND session.expires_at > UTC_TIMESTAMP() AND account.active = 1
               AND session.security_version = account.security_version',
            ['token_hash' => hash('sha256', $token), 'code_hash' => hash('sha256', $code), 'challenge' => $challenge]
        );
        return $updated && self::authenticate($token) > 0 ? $token : null;
    }

    public static function authenticate(string $token): int
    {
        if (!preg_match('/\A[a-f0-9]{64}\z/', $token)) {
            return 0;
        }
        return (int)self::fetchValue(
            'SELECT session.IDuser FROM messaging_mobile_session session
             INNER JOIN `user` account ON account.id = session.IDuser
             WHERE session.token_hash = :token_hash AND session.expires_at > UTC_TIMESTAMP() AND account.active = 1
               AND session.security_version = account.security_version',
            ['token_hash' => hash('sha256', $token)]
        );
    }

    public static function revoke(string $token): bool
    {
        return self::execute(
            'DELETE FROM messaging_mobile_session WHERE token_hash = :token_hash',
            ['token_hash' => hash('sha256', $token)]
        );
    }

    public static function revokeForUser(int $userId): bool
    {
        return self::execute('DELETE FROM messaging_mobile_session WHERE IDuser = :user_id', ['user_id' => $userId]);
    }
}
