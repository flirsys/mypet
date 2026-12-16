<?php
$houseInfo = \core\Core::getHouseInfo((int)$all_level);
$houseName = $houseInfo['name'];
$rating = (float)$houseInfo['rating'];
$houseExpBonus = (int)$houseInfo['stars'] * 5;

$unreadMail = $mess->getUnreadCount((int)$core->user['id']);

if (!isset($claimedMedalIds)) {
  $claimedMedalIds = (new \core\TaskManager())->getClaimedMedalIds((int)$user['id']);
}
$claimedMedalIds = array_values(array_filter(array_map('intval', $claimedMedalIds), fn($m) => $m >= 1 && $m <= 9 && isset($medal_list[$m])));
sort($claimedMedalIds);
$all_medal = count($claimedMedalIds);

$all_cup = (int)$all_cup;
$cupsExpanded = isset($_GET['cups']) && $_GET['cups'] === '1';
$profShowTitle = $showTitle ?? ($cup_list[$all_cup]['title'] ?? $cup_list[$all_cup]['ru'] ?? 'Новичок');
$profLvl = (int)$user['level'];

$profFriendsCount = isset($friendsCount) ? (int)$friendsCount : 0;
$profFriendsOnline = isset($friendsOnlineCount) ? (int)$friendsOnlineCount : 0;
?>

<?php if ($core->isBanned()): ?>
  <?=$core->renderProfileBanBanner()?>
<?php endif; ?>

<!-- PET AVATAR & 6 GEAR SLOTS -->
<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <table class="pet_profile">
      <tbody>
        <tr>
          <td><a class="item" href="/gear"><img class="item_icon" src="/view/image/item/<?=$pet_c1 > 0 ? $sets_list[$pet_c1][1]['name'] : 'empty'?>.png" alt=""></a></td>
          <td rowspan="3" colspan="2"><a href="/avatars"><img class="ava_prof" src="/view/image/avatar<?=(int)$user['pet']?>.png" alt="<?=\core\Security::escape($user['name'])?>"></a></td>
          <td><a class="item" href="/gear"><img class="item_icon" src="/view/image/item/<?=$pet_c2 > 0 ? $sets_list[$pet_c2][2]['name'] : 'empty'?>.png" alt=""></a></td>
        </tr>
        <tr>
          <td><a class="item" href="/gear"><img class="item_icon" src="/view/image/item/<?=$pet_c3 > 0 ? $sets_list[$pet_c3][3]['name'] : 'empty'?>.png" alt=""></a></td>
          <td><a class="item" href="/gear"><img class="item_icon" src="/view/image/item/<?=$pet_c4 > 0 ? $sets_list[$pet_c4][4]['name'] : 'empty'?>.png" alt=""></a></td>
        </tr>
        <tr>
          <td><a class="item" href="/gear"><img class="item_icon" src="/view/image/item/<?=$pet_c5 > 0 ? $sets_list[$pet_c5][5]['name'] : 'empty'?>.png" alt=""></a></td>
          <td><a class="item" href="/gear"><img class="item_icon" src="/view/image/item/<?=$pet_c6 > 0 ? $sets_list[$pet_c6][6]['name'] : 'empty'?>.png" alt=""></a></td>
        </tr>
      </tbody>
    </table>
  </div></div></div></div></div>
</div>

<!-- MEDALS -->
<?php if ($all_medal > 0): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 omin_medals">
      <?php foreach (array_slice(array_reverse($claimedMedalIds), 0, 5) as $mId): ?>
        <a class="m2 ilblock" href="/cups_medals?type=medals"><img class="item_icon" src="/view/image/item/<?=$medal_list[$mId]['name']?>.png" alt="<?=\core\Security::escape($medal_list[$mId]['ru'])?>"></a>
      <?php endforeach; ?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<!-- CUPS -->
<?php if ($all_cup > 0): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 omin_medals">
      <?php
        $cupMax = min(33, $all_cup);
        $cupStart = $cupsExpanded ? 1 : max(1, $cupMax - 4);
        for ($i = $cupMax; $i >= $cupStart; $i--):
          $cName = $cup_list[$i]['name'] ?? 'cup1';
      ?>
        <a class="m2 ilblock" href="/cups_medals?type=cups"><img class="item_icon" src="/view/image/item/<?=$cName?>.png" alt=""></a>
      <?php endfor; ?>
      <?php if (!$cupsExpanded && $all_cup > 5): ?>
        <div class="w100 cntr mt3">
          <a class="expand_link font_12" href="/profile?cups=1"><span>Показать все (<?=$all_cup?>)</span></a>
        </div>
      <?php endif; ?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<!-- HOUSE CARD (.ui_row) -->
<?php if ($profLvl >= \core\Core::getLevelGate('house')): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="ui_row">
        <a class="ui_row_ico" href="/house">
          <img src="/view/image/myhome<?=min(5, (int)$houseInfo['tier'])?>.png" height="48" alt="">
        </a>
        <div class="ui_row_body">
          <div class="ui_row_title"><a class="darkgreen_link" href="/house"><?=\core\Security::escape($houseName)?></a></div>
          <div class="ui_row_sub">
            <span class="nowrap">
              <?php for ($i = 1; $i <= 5; $i++):
                $s = 1;
                if ($rating >= $i) $s = 3;
                elseif ($rating > $i - 1 && $rating < $i) $s = 2;
              ?>
                <img class="price_img" src="/view/image/icons/star<?=$s?>.png" alt="">
              <?php endfor; ?>
            </span>
          </div>
        </div>
        <div class="ui_row_act">
          <span class="stat_pair_item font_12 bold c_brown3"><img class="price_img" src="/view/image/icons/level.png" alt=""><?=(int)$all_level?> / 120</span>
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
          <a class="darkgreen_link" href="/avatars"><?=\core\Security::escape($user['name'])?></a>
          <span class="lvl_badge"><img class="price_img" src="/view/image/icons/level.png" alt=""><?=$profLvl?></span>
        </span>
      </div>

      <?php if ((int)$user['premium_time'] > time()): ?>
        <div class="prof_stat_row">
          <span class="prof_stat_key">
            <img class="price_img" src="/view/image/item/vip1.png" width="18" alt="">
            <span>Премиум</span>
          </span>
          <span class="prof_stat_val c_green">до <?=$core->formatDate((int)$core->user['premium_time'])?></span>
        </div>
      <?php endif; ?>

      <div class="prof_stat_row">
        <span class="prof_stat_key">
          <img class="price_img" src="/view/image/icons/about.png" alt="">
          <a href="/anketa" class="darkgreen_link">О себе</a>
        </span>
        <span class="prof_stat_val c_brown3" style="font-weight: normal;">
          <?=$bio_me != '' ? \core\Security::escape($bio_me) : '<a href="/anketa" class="darkgreen_link">заполнить</a>'?>
        </span>
      </div>

      <div class="prof_stat_row">
        <span class="prof_stat_key">
          <img class="price_img" src="/view/image/icons/expirience.png" alt="">
          <span>Опыт</span>
        </span>
        <span class="prof_stat_val">
          <?=number_format((int)$user['exp'], 0, '', ' ')?> / <?=number_format((int)$user['exp_max'], 0, '', ' ')?>
          <span class="c_gray font_12">(<?=min(100, (int)$user['exp_p'])?>%)</span>
        </span>
      </div>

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
        <span class="prof_stat_val"><?=\core\Security::escape($profShowTitle)?></span>
      </div>

      <div class="prof_stat_row">
        <span class="prof_stat_key">
          <img class="price_img" src="/view/image/icons/coin.png" alt="">
          <span>Монеты</span>
        </span>
        <span class="prof_stat_val"><?=number_format((int)$user['coin'], 0, '', ' ')?></span>
      </div>

      <div class="prof_stat_row">
        <span class="prof_stat_key">
          <img class="price_img" src="/view/image/icons/heart.png" alt="">
          <span>Сердечки</span>
        </span>
        <span class="prof_stat_val"><?=number_format((int)$user['heart'], 0, '', ' ')?></span>
      </div>

      <?php if (!empty($profileClub)): ?>
        <div class="prof_stat_row">
          <span class="prof_stat_key">
            <img class="price_img" src="/view/image/icons/club2.png" alt="">
            <span>Клуб</span>
          </span>
          <span class="prof_stat_val">
            <a href="/club?id=<?=(int)$profileClub['id']?>" class="darkgreen_link td_un"><?=\core\Security::escape($profileClub['name'])?></a>,
            <span class="c_brown3"><?=\core\Security::escape($profileClubRole)?></span>
          </span>
        </div>
        <div class="prof_stat_row">
          <span class="prof_stat_key">
            <img class="price_img" src="/view/image/icons/star3.png" alt="">
            <span>Верность клубу</span>
          </span>
          <span class="prof_stat_val"><?=(int)$profileClubLoyalty?>% <span class="c_gray font_12">(<?=(int)$profileClubDays?> дн.)</span></span>
        </div>
        <div class="prof_stat_row">
          <span class="prof_stat_key">
            <img class="price_img" src="/view/image/icons/budget.png" alt="">
            <span>Вклад в клуб</span>
          </span>
          <span class="prof_stat_val">
            <span class="stat_pair">
              <span class="stat_pair_item"><img class="price_img" src="/view/image/icons/coin.png" alt=""><?=$core->formatNumber((int)($profileClub['coin_contributed'] ?? ($clubContribution ?? 0)))?></span>
              <span class="stat_pair_item"><img class="price_img" src="/view/image/icons/heart.png" alt=""><?=$core->formatNumber((int)($profileClub['heart_contributed'] ?? 0))?></span>
            </span>
          </span>
        </div>
      <?php endif; ?>

      <div class="prof_stat_row">
        <span class="prof_stat_key">
          <img class="price_img" src="/view/image/icons/calendar.png" alt="">
          <span>Дней в игре</span>
        </span>
        <span class="prof_stat_val"><?=max(1, (int)$user['days'])?></span>
      </div>
    </div>
  </div></div></div></div></div>
</div>

<!-- PRIMARY MENU -->
<div class="marea mt5">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/messages" class="mb_ttl post">
        <span>Почта</span>
        <?php if ($unreadMail > 0): ?>
          <span class="mbtn_meta ready"><img class="price_img" src="/view/image/icons/post_new.png" alt=""><?=$unreadMail?></span>
        <?php else: ?>
          <span class="mbtn_meta"><img class="price_img" src="/view/image/icons/post.png" alt="">0</span>
        <?php endif; ?>
      </a>
    </div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/friend_list" class="mb_ttl friends">
        <span>Друзья</span>
        <span class="mbtn_meta <?=$profFriendsOnline > 0 ? 'ready' : ''?>">
          <img class="price_img" src="/view/image/icons/happy.png" alt=""><?=$profFriendsCount?><?php if ($profFriendsOnline > 0): ?> <img class="price_img" src="/view/image/icons/online.png" alt=""><?=$profFriendsOnline?><?php endif; ?>
        </span>
      </a>
    </div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/gear" class="mb_ttl slots"><span>Одежда</span><span class="mbtn_meta"><img class="price_img" src="/view/image/icons/slots.png" alt=""><?=(int)$all_c?> / 6</span></a>
    </div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/chest" class="mb_ttl chest"><span>Шкаф</span><span class="mbtn_meta"><img class="price_img" src="/view/image/icons/chest.png" alt=""><?=(int)$all_chest?> / 20</span></a>
    </div></div></div>
  </div></div></div></div></div>
</div>

<!-- ACHIEVEMENTS & GIFTS -->
<div class="marea mt5">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/cups_medals?type=medals" class="mb_ttl medal"><span>Медали</span><span class="mbtn_meta"><img class="price_img" src="/view/image/icons/medal.png" alt=""><?=$all_medal?> / 9</span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/cups_medals?type=cups" class="mb_ttl achieve"><span>Награды</span><span class="mbtn_meta"><img class="price_img" src="/view/image/icons/achieve.png" alt=""><?=$all_cup?> / 33</span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/gifts" class="mb_ttl gifts"><span>Подарки</span><span class="mbtn_meta"><img class="price_img" src="/view/image/icons/gift.png" alt=""><?=(int)$all_gifts?></span></a></div></div></div>
  </div></div></div></div></div>
</div>

<!-- PROGRESS SECTIONS -->
<div class="marea mt5">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/food_play?back=profile" class="mb_ttl food_play"><span>Еда и игры</span><span class="mbtn_meta"><img class="price_img" src="/view/image/icons/food_play.png" alt=""><?=(int)$u_food + (int)$u_play?></span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/train" class="mb_ttl train"><span>Тренировка</span><span class="mbtn_meta"><img class="price_img" src="/view/image/icons/glamour.png" alt=""><?=(int)$all_train?></span></a></div></div></div>
    <?php if ($profLvl >= \core\Core::getLevelGate('assistants')): ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/assistants" class="mb_ttl assistants"><span>Работники</span><span class="mbtn_meta"><img class="price_img" src="/view/image/icons/level.png" alt=""><?=(int)$all_assi?></span></a></div></div></div>
    <?php endif; ?>
    <?php if ($profLvl >= \core\Core::getLevelGate('jewels')): ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/jewels" class="mb_ttl jewels"><span>Драгоценности</span><span class="mbtn_meta"><img class="price_img" src="/view/image/icons/level.png" alt=""><?=(int)$all_j?></span></a></div></div></div>
    <?php endif; ?>
    <?php if ($profLvl >= \core\Core::getLevelGate('garden')): ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/garden" class="mb_ttl garden"><span>Зимний сад</span><span class="mbtn_meta"><img class="price_img" src="/view/image/icons/level.png" alt=""><?=(int)$all_f?></span></a></div></div></div>
    <?php endif; ?>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/collections" class="mb_ttl collection"><span>Коллекции</span><span class="mbtn_meta"><img class="price_img" src="/view/image/icons/star3.png" alt=""><?=(int)($all_collections ?? 0)?></span></a></div></div></div>
  </div></div></div></div></div>
</div>
