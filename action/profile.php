<?php
  include DIR.'/icl/medals.php';
  include DIR.'/icl/cups.php';
  include DIR.'/icl/sets.php';
  $gifts = new core\Gifts();
  $chest = new core\Chest();

  [$user, $_my] = $core->resolveTargetUser($_GET['id'] ?? null);
  if (!$_my) {
    header('Location: /view_profile?pet_id=' . (int)$user['id']);
    exit;
  }
  if (isset($_GET['id'])) {
    header('Location: /profile');
    exit;
  }
  $g_shop = $core->getAllG($user, 'shop') ?: [];
  $dop_href = '?';
  $all_chest = $chest->getAllC($user['id']);
  $all_j = 0;
  $all_f = 0;
  for ($i = 1; $i <= 6; $i++) {
    $all_j += (int)($g_shop['j' . $i] ?? 0);
    $all_f += (int)($g_shop['f' . $i] ?? 0);
  }

  $all_c = 0;
  for ($i = 1; $i <= 6; $i++) {
    ${'pet_c' . $i} = (int)($g_shop['c' . $i] ?? 0);
    if (${'pet_c' . $i} !== 0) $all_c++;
  }

  $all_level = $core->getHouseLevel($g_shop);
  $stars = max(0, floor(($all_level / 120) * 10));


  $g_bio = $core->getAllG($user, 'bio');
  $bio_me = $g_bio['me'] ?? null;

  $all_medal = $core->getG($user, 'shop', 'medal');
  $all_cup = $core->getG($user, 'shop', 'cup');
  
  $u_food = $core->getG($user, 'shop', 'food');
  $u_play = $core->getG($user, 'shop', 'play');

  $g_train = $core->getAllG($user, 'train');
  $all_train = ($g_train['cloth'] ?? 0) + ($g_train['accessory'] ?? 0) + ($g_train['style'] ?? 0) + ($g_train['glade'] ?? 0);
  $my_id = (int)($core->user['id'] ?? 0);
  $my_profile = $_my;

  $all_gifts = $gifts->getTotalGift($user['id']);

  $assi1 = $g_shop['a1'] ?? 0;
  $assi2 = $g_shop['a2'] ?? 0;
  $assi3 = $g_shop['a3'] ?? 0;
  $all_assi = $assi1 + $assi2 + $assi3;

  $clubModel = new \core\Club();
  $profileClub = $clubModel->getUserClub((int)$user['id']);
  $profileClubRole = $profileClub ? (\core\Club::$roleNames[(int)$profileClub['user_role']] ?? 'Участник') : null;
  $profileClubLoyalty = $profileClub ? $clubModel->getLoyalty($profileClub) : 0;
  $profileClubDays = $profileClub ? $clubModel->getDaysInClub($profileClub) : 0;