<?php
$rating = $stars / 2;
$houseName = match(true) {
  $all_level >= 120 => 'Королевский замок',
  $all_level >= 90  => 'Элитный особняк',
  $all_level >= 60  => 'Красивый коттедж',
  $all_level >= 30  => 'Уютный дом',
  default           => 'Простой домик'
};
$houseExpBonus = (int)floor($rating) * 5;
$totalGearUp = 0;
$gShopProf = $core->getAllG($user, 'shop') ?: [];
for ($gu = 1; $gu <= 6; $gu++) $totalGearUp += (int)($gShopProf['c' . $gu . '_up'] ?? 0);
$unreadMail = $mess->getUnreadCount((int)$core->user['id']);
?>

<!-- PET AVATAR & 6 GEAR SLOTS -->
<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <table class="pet_profile">
      <tbody>
        <tr>
          <td><a class="item" href="/gear"><img class="item_icon" src="/view/image/item/<?=$pet_c1 > 0 ? $sets_list[$pet_c1][1]['name'] : 'empty'?>.png" alt=""></a></td>
          <td rowspan="3" colspan="2"><a href="/avatars"><img class="ava_prof" src="/view/image/avatar<?=(int)$user['pet']?>.png" alt="<?=htmlspecialchars($user['name'])?>"></a></td>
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
      <?php for ($i = min(9, (int)$all_medal); $i >= max(1, min(9, (int)$all_medal) - 4); $i--): ?>
        <a class="m2 ilblock" href="/cups_medals?type=medals"><img class="item_icon" src="/view/image/item/<?=$medal_list[$i]['name']?>.png" alt=""></a>
      <?php endfor; ?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<!-- CUPS -->
<?php if ($all_cup > 0): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 omin_medals">
      <?php for ($i = min(33, (int)$all_cup); $i >= max(1, min(33, (int)$all_cup) - 4); $i--): ?>
        <a class="m2 ilblock" href="/cups_medals?type=cups"><img class="item_icon" src="/view/image/item/<?=$cup_list[$i]['name']?>.png" alt=""></a>
      <?php endfor; ?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<!-- HOUSE CARD (.ui_row) -->
<?php if ((int)$user['level'] >= 3): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="ui_row">
        <a class="ui_row_ico" href="/house">
          <img src="/view/image/myhome<?=min(5, (int)floor($rating))?>.png" height="48" alt="">
        </a>
        <div class="ui_row_body">
          <div class="ui_row_title"><a class="darkgreen_link" href="/house"><?=htmlspecialchars($houseName)?></a></div>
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
          <span class="font_12 bold c_brown3"><?=$all_level?> / 120</span>
          <?php if ($houseExpBonus > 0): ?>
            <span class="font_12 c_green bold">+<?=$houseExpBonus?>% опыта</span>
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
          <a class="darkgreen_link" href="/avatars"><?=htmlspecialchars($user['name'])?></a> &middot; <?=(int)$user['level']?> ур.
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
          <?=$bio_me != '' ? htmlspecialchars($bio_me) : '<a href="/anketa" class="darkgreen_link">заполнить</a>'?>
        </span>
      </div>

      <div class="prof_stat_row">
        <span class="prof_stat_key">
          <img class="price_img" src="/view/image/icons/expirience.png" alt="">
          <span>Опыт</span>
        </span>
        <span class="prof_stat_val">
          <?=number_format((int)$user['exp'], 0, '', ' ')?> / <?=number_format((int)$user['exp_max'], 0, '', ' ')?>
          <span class="c_gray font_12">(<?=(int)$user['exp_p']?>%)</span>
        </span>
      </div>

      <div class="prof_stat_row">
        <span class="prof_stat_key">
          <img class="price_img" src="/view/image/icons/beauty.png" alt="">
          <span>Красота</span>
        </span>
        <span class="prof_stat_val">
          <?=number_format((int)$user['beauty'], 0, '', ' ')?>
          <?php if ($totalGearUp > 0): ?><span class="c_green font_12">(+<?=$totalGearUp?>)</span><?php endif; ?>
        </span>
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
            <a href="/club?id=<?=(int)$profileClub['id']?>" class="darkgreen_link td_un"><?=htmlspecialchars($profileClub['name'])?></a>,
            <span class="c_brown3"><?=htmlspecialchars($profileClubRole)?></span>
          </span>
        </div>
        <div class="prof_stat_row">
          <span class="prof_stat_key">
            <img class="price_img" src="/view/image/icons/star3.png" alt="">
            <span>Верность клубу</span>
          </span>
          <span class="prof_stat_val"><?=$profileClubLoyalty?>% <span class="c_gray font_12">(<?=$profileClubDays?> дн.)</span></span>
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
        <?php if ($unreadMail > 0): ?><span class="mbtn_meta ready">+<?=$unreadMail?> новых</span><?php endif; ?>
      </a>
    </div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/gear" class="mb_ttl slots"><span>Одежда</span><span class="mbtn_meta"><?=$all_c?> / 6</span></a>
    </div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/chest" class="mb_ttl chest"><span>Шкаф</span><span class="mbtn_meta"><?=$all_chest?> / 20</span></a>
    </div></div></div>
  </div></div></div></div></div>
</div>

<!-- ACHIEVEMENTS & GIFTS -->
<div class="marea mt5">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/cups_medals?type=medals" class="mb_ttl medal"><span>Медали</span><span class="mbtn_meta"><?=(int)$all_medal?> / 9</span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/cups_medals?type=cups" class="mb_ttl achieve"><span>Награды</span><span class="mbtn_meta"><?=(int)$all_cup?> / 33</span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/gifts" class="mb_ttl gifts"><span>Подарки</span><span class="mbtn_meta"><?=$all_gifts?></span></a></div></div></div>
  </div></div></div></div></div>
</div>

<!-- PROGRESS SECTIONS -->
<div class="marea mt5">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/food_play?back=profile" class="mb_ttl food_play"><span>Еда и игры</span><span class="mbtn_meta"><?=$u_food + $u_play?></span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/train" class="mb_ttl train"><span>Тренировка</span><span class="mbtn_meta">Гламур <?=$all_train?></span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/assistants" class="mb_ttl assistants"><span>Работники</span><span class="mbtn_meta">Ур. <?=$all_assi?></span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/jewels" class="mb_ttl jewels"><span>Драгоценности</span><span class="mbtn_meta">Ур. <?=$all_j?></span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/garden" class="mb_ttl garden"><span>Зимний сад</span><span class="mbtn_meta">Ур. <?=$all_f?></span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/collections" class="mb_ttl collection"><span>Коллекции</span><span class="mbtn_meta">Артефакты</span></a></div></div></div>
  </div></div></div></div></div>
</div>
