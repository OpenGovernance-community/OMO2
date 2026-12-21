<?php

function commonParseInvitationEmailRecipients($value): array
{
    $rawItems = [];
    foreach (is_array($value) ? $value : [$value] as $list) {
        $item = '';
        $quoted = false;
        $escaped = false;
        $inAddress = false;
        // Keep separators inside quoted names and angle-bracketed addresses.
        foreach (str_split((string)$list) as $character) {
            if (!$quoted && !$inAddress && str_contains("\r\n,;", $character)) {
                $rawItems[] = $item;
                $item = '';
                continue;
            }
            $item .= $character;
            if ($escaped) {
                $escaped = false;
            } elseif ($quoted && $character === '\\') {
                $escaped = true;
            } elseif ($character === '"') {
                $quoted = !$quoted;
            } elseif (!$quoted && $character === '<') {
                $inAddress = true;
            } elseif (!$quoted && $character === '>') {
                $inAddress = false;
            }
        }
        $rawItems[] = $item;
    }

    $recipients = [];
    foreach ($rawItems as $item) {
        $email = trim($item);
        $name = '';
        if (preg_match('/^(.*?)<([^<>]+)>$/s', $email, $matches)) {
            $email = trim($matches[2]);
            $name = trim($matches[1]);
            if (strlen($name) >= 2 && $name[0] === '"' && substr($name, -1) === '"') {
                $name = preg_replace('/\\\\(.)/s', '$1', substr($name, 1, -1));
            }
            $name = trim(preg_replace('/[\r\n\t]+/', ' ', $name));
        }
        $email = mb_strtolower($email, 'UTF-8');
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            continue;
        }

        // A later bare duplicate must not erase a supplied name.
        if (!isset($recipients[$email]) || ($recipients[$email]['display_name'] === '' && $name !== '')) {
            $recipients[$email] = ['email' => $email, 'display_name' => $name];
        }
    }

    return array_values($recipients);
}

function commonFormatInvitationEmailRecipient(string $email, string $name): string
{
    $name = trim($name);
    return $name === ''
        ? $email
        : '"' . addcslashes($name, '"\\') . '" <' . $email . '>';
}
