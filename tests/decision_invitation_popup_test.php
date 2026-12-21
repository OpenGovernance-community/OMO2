<?php
declare(strict_types=1);

// Run as www-data in local Docker to exercise the save and invitation endpoints.
$_SERVER['HTTP_HOST'] = 'localtest.me';
$_SERVER['HTTPS'] = 'on';
require_once __DIR__ . '/mcp_test_helpers.php';
require_once dirname(__DIR__) . '/common/invitation_recipients.php';

use dbObject\{Application, DecisionInvitation, DecisionProcess, HolonPermission, OrganizationApplication, Permission, User, UserHolon, UserOrganization};

function decisionInvitationRequest(string $endpoint, ?array $post = null): string
{
    if ($post !== null) {
        $post['_csrf'] = commonCsrfToken();
    }
    $cookie = session_name() . '=' . session_id();
    session_write_close();
    $curl = curl_init('https://localhost/omo/api/decision/' . $endpoint);
    curl_setopt_array($curl, [CURLOPT_RETURNTRANSFER => true, CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false, CURLOPT_TIMEOUT => 30, CURLOPT_HTTPHEADER => ['Host: localtest.me', 'Cookie: ' . $cookie]]);
    if ($post !== null) {
        curl_setopt_array($curl, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => http_build_query($post)]);
    }
    $body = curl_exec($curl);
    $code = (int)curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    session_start();
    mcpCheck($code === 200 && is_string($body), 'Invitation request ' . $code . ': ' . substr((string)$body, 0, 400));
    return $body;
}

function decisionInvitationPopup(string $endpoint): DOMXPath
{
    $document = new DOMDocument();
    $previous = libxml_use_internal_errors(true);
    $document->loadHTML('<meta charset="utf-8">' . decisionInvitationRequest($endpoint));
    libxml_clear_errors();
    libxml_use_internal_errors($previous);
    return new DOMXPath($document);
}

function decisionInvitationSave(string $endpoint, array $post): array
{
    $body = decisionInvitationRequest($endpoint, $post);
    $data = json_decode($body, true);
    mcpCheck(!empty($data['status']), 'Invitation save failed: ' . substr($body, 0, 700));
    return $data;
}

$previousSession = $_SESSION;
$items = mcpFixtures(false);
$decision = new DecisionProcess();
try {
    $oid = (int)$items['org']->getId();
    $uid = (int)$items['user']->getId();
    $hid = (int)$items['root']->getId();
    $_SESSION = ['currentUser' => $uid, 'currentOrganization' => $oid,
        'auth_security_version' => (int)$items['user']->get('security_version')];
    $items['root']->set('IDholon_org', $hid);
    mcpCheck(!empty($items['root']->save()['status']), 'Save the root context.');
    $app = new Application();
    mcpCheck($app->load(['hash', 'decision']), 'Decision app exists.');
    $items['decision_app'] = mcpFixture(OrganizationApplication::class,
        ['IDorganization' => $oid, 'IDapplication' => $app->getId(), 'active' => 1]);
    $items['owner_assignment'] = mcpFixture(UserHolon::class,
        ['IDholon' => $hid, 'IDuser' => $uid, 'active' => 1, 'is_membership' => 1]);
    $items['create_permission'] = mcpFixture(HolonPermission::class,
        ['IDholon' => $hid, 'IDpermission' => Permission::findByKey('CAN_CREATE_DECISION')->getId(), 'range' => 'self', 'member_type' => 'member']);
    $items['member'] = mcpFixture(User::class, ['email' => bin2hex(random_bytes(8)) . '@example.invalid', 'active' => 1]);
    $memberId = (int)$items['member']->getId();
    $items['member_membership'] = mcpFixture(UserOrganization::class, ['IDuser' => $memberId, 'IDorganization' => $oid, 'active' => 1]);

    $input = "Alice Émond <ALICE@example.invalid>; plain@example.invalid\r\n"
        . '"Dupont, Marie; équipe" <marie@example.invalid>, alice@example.invalid';
    $created = decisionInvitationSave('modules/vote/save.php', [
        'oid' => $oid, 'cid' => $hid, 'process_title' => 'Invitation fixture', 'title' => 'Question',
        'status' => 'draft', 'evaluation_method' => 'simple_vote', 'proposal_content_title' => 1, 'proposals' => ['A', 'B'],
        'invitation_inline_enabled' => 1, 'invitation_user_ids' => [$memberId], 'invitation_emails' => $input,
    ]);
    $id = (int)($created['decisionId'] ?? 0);
    mcpCheck($id > 0 && $decision->load($id, true), 'Creation saves the ballot and its invitations.');
    $invitation = DecisionInvitation::findByDecisionAndEmail($id, 'alice@example.invalid');
    mcpCheck($invitation && $invitation->get('display_name') === 'Alice Émond', 'The name is stored separately from the normalized address.');
    $aliceId = (int)$invitation->getId();
    mcpCheck(count($decision->getInvitations(true)) === 4, 'Two names, a bare address and an individual member are saved without duplicates.');
    $recipients = array_column($decision->getInvitationEmailRecipients(), 'display_name', 'email');
    mcpCheck(($recipients['marie@example.invalid'] ?? '') === 'Dupont, Marie; équipe', 'Participant synchronization preserves the name.');

    $endpoint = 'invitations_popup.php?' . http_build_query(['oid' => $oid, 'cid' => $hid, 'id' => $id]);
    $popup = decisionInvitationPopup($endpoint);
    $visibleEmailField = '//div[@id="omoDecisionInvitationsTabGuests" and not(@hidden)]//textarea[@name="emails"]';
    $reopened = $popup->evaluate('string(' . $visibleEmailField . ')');
    mcpCheck(commonParseInvitationEmailRecipients($reopened) === commonParseInvitationEmailRecipients($input),
        'Inviter opens on the saved guests and prefills exactly the stored recipients.');
    mcpCheck($popup->query('//input[@name="user_ids[]" and @value="' . $memberId . '" and @checked]')->length === 1,
        'Saved members stay selected in their tab.');

    decisionInvitationSave($endpoint, ['user_ids' => [$memberId], 'emails' => $reopened]);
    $invitation = DecisionInvitation::findByDecisionAndEmail($id, 'alice@example.invalid');
    mcpCheck($invitation && (int)$invitation->getId() === $aliceId && $invitation->get('display_name') === 'Alice Émond',
        'Reapplying the saved list preserves the identity and name.');
    decisionInvitationSave($endpoint, ['user_ids' => [$memberId], 'emails' => '']);
    $popup = decisionInvitationPopup($endpoint);
    mcpCheck($popup->query('//*[@id="omoDecisionInvitationsTabMembers" and not(@hidden)]')->length === 1
        && trim($popup->evaluate('string(//textarea[@name="emails"])')) === '', 'Revoked guests stay absent while the saved member is shown.');
    echo "decision_invitation_popup_test: OK\n";
} finally {
    if ($decision->getId()) {
        $decision->deleteWithRelations();
    }
    mcpCleanup($items);
    $_SESSION = $previousSession;
}
