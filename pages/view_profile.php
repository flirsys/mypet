<?php
$vpFlashOk = $_SESSION['flash_ok'] ?? null;
$vpFlashErr = $_SESSION['flash_err'] ?? null;
unset($_SESSION['flash_ok'], $_SESSION['flash_err']);

$houseInfo = $houseInfo ?? \core\Core::getHouseInfo((int)$houseLevel);
$houseName = $houseInfo['name'];
$houseRating = (float)$houseInfo['rating'];
$houseExpBonus = (int)$houseInfo['stars'] * 5;

if (!isset($claimedMedalIds)) {
  $claimedMedalIds = (new \core\TaskManager())->getClaimedMedalIds((int)$userId);
}
$claimedMedalIds = array_values(array_filter(array_map('intval', $claimedMedalIds), fn($m) => $m >= 1 && $m <= 9 && isset($medal_list[$m])));
sort($claimedMedalIds);
$all_medal = count($claimedMedalIds);

$targetIsOnline = isset($targetOnline) ? (bool)$targetOnline : \core\Core::isUserOnline($user);
$canInviteToClub = false;
if (!isset($canInvite)) {
  if (!$club && (int)$user['level'] >= \core\Core::getLevelGate('club')) {
    $viewerClubVp = (new \core\Club())->getUserClub((int)($core->user['id'] ?? 0));
    if ($viewerClubVp && (int)$viewerClubVp['user_role'] >= \core\Club::ROLE_CURATOR) {
      $canInviteToClub = true;
    }
  }
} else {
  $canInviteToClub = (bool)$canInvite;
}
?>

<?php if (!empty($vpFlashErr)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4"><?=\core\Security::escape($vpFlashErr)?></div></div></div>
  </div>
<?php endif; ?>
<?php if (!empty($vpFlashOk)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4"><?=\core\Security::escape($vpFlashOk)?></div></div></div>
  </div>
<?php endif; ?>

<!-- PET AVATAR & 6 GEAR SLOTS -->
<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <table class="pet_profile">
      <tbody>
        <tr>
          <td><a href="/view_gear?pet_id=<?=(int)$userId?>"><img class="item_icon" src="/view/image/item/<?=$gearIcons[1]?>.png" alt=""></a></td>
          <td rowspan="3" colspan="2"><img class="ava_prof" src="/view/image/avatar<?=(int)$user['pet']?>.png" alt="<?=\core\Security::escape($user['name'])?>"></td>
          <td><a href="/view_gear?pet_id=<?=(int)$userId?>"><img class="item_icon" src="/view/image/item/<?=$gearIcons[2]?>.png" alt=""></a></td>
        </tr>
        <tr>
          <td><a href="/view_gear?pet_id=<?=(int)$userId?>"><img class="item_icon" src="/view/image/item/<?=$gearIcons[3]?>.png" alt=""></a></td>
          <td><a href="/view_gear?pet_id=<?=(int)$userId?>"><img class="item_icon" src="/view/image/item/<?=$gearIcons[4]?>.png" alt=""></a></td>
        </tr>
        <tr>
          <td><a href="/view_gear?pet_id=<?=(int)$userId?>"><img class="item_icon" src="/view/image/item/<?=$gearIcons[5]?>.png" alt=""></a></td>
          <td><a href="/view_gear?pet_id=<?=(int)$userId?>"><img class="item_icon" src="/view/image/item/<?=$gearIcons[6]?>.png" alt=""></a></td>
        </tr>
      </tbody>
    </table>
  </div></div></div></div></div>
</div>

<!-- MEDALS (only when earned) -->
<?php if ($all_medal > 0): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 omin_medals">
      <?php foreach (array_slice(array_reverse($claimedMedalIds), 0, 5) as $mId): ?>
        <a href="/view_medals?pet_id=<?=(int)$userId?>"><img class="item_icon" src="/view/image/item/<?=$medal_list[$mId]['name']?>.png" alt="<?=\core\Security::escape($medal_list[$mId]['ru'])?>"></a>
      <?php endforeach; ?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<!-- CUPS (only when earned) -->
<?php if ((int)$all_cup > 0): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 omin_medals">
      <?php
        $cupMax = min(33, (int)$all_cup);
        $cupStart = $cupsExpanded ? 1 : max(1, $cupMax - 4);
        for ($c = $cupMax; $c >= $cupStart; $c--):
          $cName = $cup_list[$c]['name'] ?? 'cup1';
      ?>
        <a href="/view_cups?pet_id=<?=(int)$userId?>"><img class="item_icon" src="/view/image/item/<?=$cName?>.png" alt=""></a>
      <?php endfor; ?>
      <?php if (!$cupsExpanded && (int)$all_cup > 5): ?>
        <div class="w100 cntr mt3">
          <a class="expand_link font_12" href="/view_profile?pet_id=<?=(int)$userId?>&amp;cups=1"><span>Показать все (<?=(int)$all_cup?>)</span></a>
        </div>
      <?php endif; ?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<!-- HOUSE (compact 3-zone .ui_row) -->
<?php if ((int)$user['level'] >= \core\Core::getLevelGate('house')): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="ui_row">
        <a class="ui_row_ico" href="/view_home?pet_id=<?=(int)$userId?>">
          <img src="/view/image/myhome<?=min(5, (int)$houseInfo['tier'])?>.png" height="48" alt="">
        </a>
        <div class="ui_row_body">
          <div class="ui_row_title">
            <a class="darkgreen_link" href="/view_home?pet_id=<?=(int)$userId?>"><?=\core\Security::escape($houseName)?></a>
          </div>
          <div class="ui_row_sub">
            <span class="nowrap">
              <?php for ($s = 1; $s <= 5; $s++):
                $st = 1;
                if ($houseRating >= $s) $st = 3;
                elseif ($houseRating > $s - 1 && $houseRating < $s) $st = 2;
              ?>
                <img class="price_img" src="/view/image/icons/star<?=$st?>.png" alt="">
              <?php endfor; ?>
            </span>
          </div>
        </div>
        <div class="ui_row_act">
          <span class="stat_pair_item font_12 bold c_brown3"><img class="price_img" src="/view/image/icons/level.png" alt=""><?=(int)$houseLevel?> / 120</span>
          <?php if ($houseExpBonus > 0): ?>
            <span class="stat_pair_item font_12 c_green bold"><img class="price_img" src="/view/image/icons/expirience.png" alt="">+<?=$houseExpBonus?>%</span>
          <?php endif; ?>
        </div>
      </div>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<!-- CLEAN 2-COLUMN PROFILE STATS -->
<div class="msg mrg_msg1 mt5 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="prof_stats_list">
      <div class="prof_stat_row">
        <span class="prof_stat_key">
          <img class="price_img" src="<?=\core\Races::getSmallAvatar((int)$user['pet'])?>" alt="">
          <span>Питомец</span>
        </span>
        <span class="prof_stat_val">
          <?=\core\Security::escape($user['name'])?>
          <span class="lvl_badge"><img class="price_img" src="/view/image/icons/level.png" alt=""><?=(int)$user['level']?></span>
        </span>
      </div>

      <div class="prof_stat_row">
        <span class="prof_stat_key">
          <img class="price_img" src="/view/image/icons/online.png" alt="">
          <span>Статус</span>
        </span>
        <span class="prof_stat_val">
          <?php if ($targetIsOnline): ?>
            <span class="prof_online_dot ico_btn_inline"><img class="price_img" src="/view/image/icons/online.png" alt=""> Онлайн</span>
          <?php else: ?>
            <span class="c_gray"><?=!empty($user['online_time']) ? $core->formatDate((int)$user['online_time']) : 'недавно'?></span>
          <?php endif; ?>
        </span>
      </div>

      <?php if (!empty($hasAnketa)): ?>
        <div class="prof_stat_row">
          <span class="prof_stat_key">
            <img class="price_img" src="/view/image/icons/about.png" alt="">
            <a href="/view_anketa?pet_id=<?=(int)$userId?>" class="darkgreen_link">О себе</a>
          </span>
          <span class="prof_stat_val c_brown3" style="font-weight: normal;">
            <?php if ($bio_me !== ''): ?>
              <?=\core\Security::escape($bio_me)?>
            <?php else: ?>
              <a href="/view_anketa?pet_id=<?=(int)$userId?>" class="darkgreen_link">открыть анкету</a>
            <?php endif; ?>
          </span>
        </div>
      <?php endif; ?>

      <div class="prof_stat_row">
        <span class="prof_stat_key">
          <img class="price_img" src="/view/image/icons/beauty.png" alt="">
          <span>Красота</span>
        </span>
        <span class="prof_stat_val">
          <?=number_format((int)$user['beauty'], 0, '', ' ')?>
        </span>
      </div>

      <div class="prof_stat_row">
        <span class="prof_stat_key">
          <img class="price_img" src="/view/image/icons/show.png" alt="">
          <span>Звание</span>
        </span>
        <span class="prof_stat_val"><?=\core\Security::escape($showTitle)?></span>
      </div>

      <?php if ($club): ?>
        <div class="prof_stat_row">
          <span class="prof_stat_key">
            <img class="price_img" src="/view/image/icons/club.png" alt="">
            <span>Клуб</span>
          </span>
          <span class="prof_stat_val">
            <a class="darkgreen_link td_un" href="/club?id=<?=(int)$club['id']?>"><?=\core\Security::escape($club['name'])?></a>,
            <?php if ($canAssign): ?>
              <a class="darkgreen_link td_un" href="/assign?pet_id=<?=(int)$userId?>"><?=\core\Club::$roleNames[(int)$club['user_role']] ?? 'Участник'?></a>
            <?php else: ?>
              <span class="c_brown3"><?=\core\Club::$roleNames[(int)$club['user_role']] ?? 'Участник'?></span>
            <?php endif; ?>
          </span>
        </div>
        <div class="prof_stat_row">
          <span class="prof_stat_key">
            <img class="price_img" src="/view/image/icons/balloons.png" alt="">
            <span>Верность клубу</span>
          </span>
          <span class="prof_stat_val"><?=(int)$loyalty?>% <span class="c_gray font_12">(<?=(int)$daysInClub?> дн.)</span></span>
        </div>
        <div class="prof_stat_row">
          <span class="prof_stat_key">
            <img class="price_img" src="/view/image/icons/budget.png" alt="">
            <span>Вклад в клуб</span>
          </span>
          <span class="prof_stat_val">
            <span class="stat_pair">
              <span class="stat_pair_item"><img class="price_img" src="/view/image/icons/coin.png" alt=""><?=$core->formatNumber((int)($club['coin_contributed'] ?? 0))?></span>
              <span class="stat_pair_item"><img class="price_img" src="/view/image/icons/heart.png" alt=""><?=$core->formatNumber((int)($club['heart_contributed'] ?? 0))?></span>
            </span>
          </span>
        </div>
      <?php endif; ?>

      <div class="prof_stat_row">
        <span class="prof_stat_key">
          <img class="price_img" src="/view/image/icons/calendar.png" alt="">
          <span>Дней в игре</span>
        </span>
        <span class="prof_stat_val"><?=(int)$daysInGame?></span>
      </div>
    </div>
  </div></div></div></div></div>
</div>

<!-- ACTIONS WITH PLAYER -->
<div class="marea mt5">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/send?id=<?=(int)$userId?>" class="mb_ttl post"><span>Написать и подарить</span><span class="mbtn_meta">Почта</span></a>
    </div></div></div>
    <?php if (!$isFriend): ?>
      <form method="post" action="/friend_list" class="block_form">
        <?=\core\Security::csrfField()?>
        <input type="hidden" name="add_id" value="<?=(int)$userId?>">
        <div class="mbtn"><div class="mb_r"><div class="mb_c">
          <button type="submit" class="mbtn_submit"><span class="mb_ttl happy"><span>Добавить в друзья</span></span></button>
        </div></div></div>
      </form>
    <?php else: ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/friend_list" class="mb_ttl happy"><span>Друзья</span><span class="mbtn_meta ready">В друзьях</span></a>
      </div></div></div>
    <?php endif; ?>
    <?php if ($canInviteToClub): ?>
      <form method="post" action="/invite" class="block_form">
        <?=\core\Security::csrfField()?>
        <input type="hidden" name="user_id" value="<?=(int)$userId?>">
        <input type="hidden" name="back" value="profile">
        <div class="mbtn"><div class="mb_r"><div class="mb_c">
          <button type="submit" class="mbtn_submit"><span class="mb_ttl add_friend"><span>Пригласить в клуб</span></span></button>
        </div></div></div>
      </form>
    <?php endif; ?>
    <form method="post" action="/view_profile?pet_id=<?=(int)$userId?>" class="block_form">
      <?=\core\Security::csrfField()?>
      <input type="hidden" name="toggle_ignore" value="1">
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <button type="submit" class="mbtn_submit"><span class="mb_ttl black_list <?=$isIgnored ? 'c_green' : ''?>"><span><?=$isIgnored ? 'Убрать из чёрного списка' : 'В чёрный список'?></span></span></button>
      </div></div></div>
    </form>
  </div></div></div></div></div>
</div>

<!-- PLAYER SECTIONS WITH RIGHT-ALIGNED COUNTERS -->
<div class="marea mt5">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/food_play?id=<?=(int)$userId?>&amp;back=view_profile?pet_id=<?=(int)$userId?>" class="mb_ttl food_play"><span>Еда и игры</span><span class="mbtn_meta"><img class="price_img" src="/view/image/icons/food_play.png" alt=""><?=(int)$foodPlayCount?></span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_train?pet_id=<?=(int)$userId?>" class="mb_ttl train"><span>Тренировка</span><span class="mbtn_meta"><img class="price_img" src="/view/image/icons/glamour.png" alt=""><?=(int)$all_train?></span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_gifts?pet_id=<?=(int)$userId?>" class="mb_ttl gifts"><span>Подарки</span><span class="mbtn_meta"><img class="price_img" src="/view/image/icons/gift.png" alt=""><?=(int)$all_gifts?></span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_assistants?pet_id=<?=(int)$userId?>" class="mb_ttl assistants"><span>Работники</span><span class="mbtn_meta"><img class="price_img" src="/view/image/icons/level.png" alt=""><?=(int)$all_assi?></span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_jewels?pet_id=<?=(int)$userId?>" class="mb_ttl jewels"><span>Драгоценности</span><span class="mbtn_meta"><img class="price_img" src="/view/image/icons/level.png" alt=""><?=(int)$all_j?></span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_garden?pet_id=<?=(int)$userId?>" class="mb_ttl garden"><span>Зимний сад</span><span class="mbtn_meta"><img class="price_img" src="/view/image/icons/level.png" alt=""><?=(int)$all_f?></span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_medals?pet_id=<?=(int)$userId?>" class="mb_ttl medal"><span>Медали</span><span class="mbtn_meta"><img class="price_img" src="/view/image/icons/medal.png" alt=""><?=$all_medal?> / 9</span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_cups?pet_id=<?=(int)$userId?>" class="mb_ttl achieve"><span>Награды</span><span class="mbtn_meta"><img class="price_img" src="/view/image/icons/achieve.png" alt=""><?=(int)$all_cup?> / 33</span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_collections?pet_id=<?=(int)$userId?>" class="mb_ttl collection"><span>Коллекции</span><span class="mbtn_meta"><img class="price_img" src="/view/image/icons/star3.png" alt=""><?=(int)$all_collections?></span></a></div></div></div>
  </div></div></div></div></div>
</div>
