<?php
function jamaicanParishes(): array {
    return ['Kingston','St. Andrew','St. Thomas','Portland','St. Mary','St. Ann','Trelawny','St. James','Hanover','Westmoreland','St. Elizabeth','Manchester','Clarendon','St. Catherine'];
}
// Only farmers store farm information. Validate on the server, not just in the form.
function farmLocation(string $role, string $phone, array &$errors): array {
    $values = [];
    foreach (['farm_name'=>150,'parish'=>50,'community'=>100,'farm_address'=>255] as $key=>$limit) {
        $value = $role === 'farmer' && is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
        if (mb_strlen($value) > $limit) $errors[] = 'Farm location field is too long.';
        $values[] = $value === '' ? null : $value;
    }
    if ($role === 'farmer') {
        if (!in_array($values[1], jamaicanParishes(), true)) $errors[] = 'Choose a Jamaican parish.';
        if (!$values[2]) $errors[] = 'Enter your farm community or town.';
        if ($phone === '') $errors[] = 'Farmers must provide a phone number.';
    }
    return $values;
}
