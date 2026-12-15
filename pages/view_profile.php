<?php
$houseRating = round(max(0, floor(($houseLevel / 120) * 10)) / 2, 1);
$houseExpBonus = (int)floor($houseRating) * 5;
?>

<!-- PET AVATAR & 6 GEAR SLOTS -->
<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <table class="pet_profile">
      <tbody>
        <tr>
          <td><a href="/view_gear?pet_id=<?=$userId?>"><img class="item_icon" src="/view/image/item/<?=$gearIcons[1]?>.png" alt=""></a></td>
          <td rowspan="3" colspan="2"><img class="ava_prof" src="/view/image/avatar<?=(int)$user['pet']?>.png" alt="<?=htmlspecialchars($user['name'])?>"></td>
          <td><a href="/view_gear?pet_id=<?=$userId?>"><img class="item_icon" src="/view/image/item/<?=$gearIcons[2]?>.png" alt=""></a></td>
        </tr>
        <tr>
          <td><a href="/view_gear?pet_id=<?=$userId?>"><img class="item_icon" src="/view/image/item/<?=$gearIcons[3]?>.png" alt=""></a></td>
          <td><a href="/view_gear?pet_id=<?=$userId?>"><img class="item_icon" src="/view/image/item/<?=$gearIcons[4]?>.png" alt=""></a></td>
        </tr>
        <tr>
          <td><a href="/view_gear?pet_id=<?=$userId?>"><img class="item_icon" src="/view/image/item/<?=$gearIcons[5]?>.png" alt=""></a></td>
          <td><a href="/view_gear?pet_id=<?=$userId?>"><img class="item_icon" src="/view/image/item/<?=$gearIcons[6]?>.png" alt=""></a></td>
        </tr>
      </tbody>
    </table>
  </div></div></div></div></div>
</div>

<!-- MEDALS (only when earned) -->
<?php if ($all_medal > 0): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 omin_medals">
      <?php for ($m = min(9, $all_medal); $m >= max(1, min(9, $all_medal) - 4); $m--): ?>
        <a href="/view_medals?pet_id=<?=$userId?>"><img class="item_icon" src="/view/image/item/medal<?=$m?>.png" alt=""></a>
      <?php endfor; ?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<!-- CUPS (only when earned) -->
<?php if ($all_cup > 0): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 omin_medals">
      <?php
        $cupMax = min(33, $all_cup);
        $cupStart = $cupsExpanded ? 1 : max(1, $cupMax - 4);
        for ($c = $cupMax; $c >= $cupStart; $c--):
          $cName = $cup_list[$c]['name'] ?? 'kubok1';
      ?>
        <a href="/view_cups?pet_id=<?=$userId?>"><img class="item_icon" src="/view/image/item/<?=$cName?>.png" alt=""></a>
      <?php endfor; ?>
      <?php if (!$cupsExpanded && $all_cup > 5): ?>
        <div class="w100 cntr mt3">
          <a class="expand_link font_12" href="/view_profile?pet_id=<?=$userId?>&amp;cups=1">Показать все (<?=$all_cup?>)</a>
        </div>
      <?php endif; ?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<!-- HOUSE (compact 3-zone .ui_row — zero floating stars!) -->
<div class="msg mrg_msg1 mt5 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="ui_row">
      <a class="ui_row_ico" href="/view_home?pet_id=<?=$userId?>">
        <img src="/view/image/myhome<?=min(5, (int)floor($houseRating))?>.png" height="48" alt="">
      </a>
      <div class="ui_row_body">
        <div class="ui_row_title">
          <a class="darkgreen_link" href="/view_home?pet_id=<?=$userId?>"><?=htmlspecialchars($houseName)?></a>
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
        <span class="font_12 bold c_brown3"><?=$houseLevel?> / 120</span>
        <?php if ($houseExpBonus > 0): ?>
          <span class="font_12 c_green bold">+<?=$houseExpBonus?>% опыта</span>
        <?php endif; ?>
      </div>
    </div>
  </div></div></div></div></div>
</div>

<!-- CLEAN 2-COLUMN PROFILE STATS -->
<div class="msg mrg_msg1 mt5 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="prof_stats_list">
      <div class="prof_stat_row">
        <span class="prof_stat_key">
          <img class="price_img" src="<?=\core\Races::getSmallAvatar((int)$user['pet'])?>" alt="">
          <span>Питомец</span>
        </span>
        <span class="prof_stat_val"><?=htmlspecialchars($user['name'])?> &middot; <?=(int)$user['level']?> ур.</span>
      </div>

      <div class="prof_stat_row">
        <span class="prof_stat_key">
          <img class="price_img" src="/view/image/icons/online.png" alt="">
          <span>Статус</span>
        </span>
        <span class="prof_stat_val">
          <?php if ($isOnline): ?>
            <span class="prof_online_dot">&bull; Онлайн</span>
          <?php else: ?>
            <span class="c_gray"><?=!empty($user['online_time']) ? $core->formatDate((int)$user['online_time']) : 'недавно'?></span>
          <?php endif; ?>
        </span>
      </div>

      <?php if (!empty($hasAnketa)): ?>
        <div class="prof_stat_row">
          <span class="prof_stat_key">
            <img class="price_img" src="/view/image/icons/about.png" alt="">
            <a href="/view_anketa?pet_id=<?=$userId?>" class="darkgreen_link">О себе</a>
          </span>
          <span class="prof_stat_val c_brown3" style="font-weight: normal;">
            <?php if ($bio_me !== ''): ?>
              <?=htmlspecialchars($bio_me)?>
            <?php else: ?>
              <a href="/view_anketa?pet_id=<?=$userId?>" class="darkgreen_link">открыть анкету</a>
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
          <?php if ($totalGearUp > 0): ?><span class="c_green font_12">(+<?=$totalGearUp?>)</span><?php endif; ?>
        </span>
      </div>

      <div class="prof_stat_row">
        <span class="prof_stat_key">
          <img class="price_img" src="/view/image/icons/show.png" alt="">
          <span>Звание</span>
        </span>
        <span class="prof_stat_val"><?=htmlspecialchars($showTitle)?></span>
      </div>

      <?php if ($club): ?>
        <div class="prof_stat_row">
          <span class="prof_stat_key">
            <img class="price_img" src="/view/image/icons/club.png" alt="">
            <span>Клуб</span>
          </span>
          <span class="prof_stat_val">
            <a class="darkgreen_link td_un" href="/club?id=<?=(int)$club['id']?>"><?=htmlspecialchars($club['name'])?></a>,
            <?php if ($canAssign): ?>
              <a class="darkgreen_link td_un" href="/assign?pet_id=<?=$userId?>"><?=\core\Club::$roleNames[(int)$club['user_role']] ?? 'Участник'?></a>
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
          <span class="prof_stat_val"><?=$loyalty?>% <span class="c_gray font_12">(<?=$daysInClub?> дн.)</span></span>
        </div>
        <div class="prof_stat_row">
          <span class="prof_stat_key">
            <img class="price_img" src="/view/image/icons/budget.png" alt="">
            <span>Вклад в клуб</span>
          </span>
          <span class="prof_stat_val">
            <img class="price_img" src="/view/image/icons/coin.png" alt=""><?=$core->formatNumber((int)($club['coin_contributed'] ?? 0))?>
            &middot;
            <img class="price_img" src="/view/image/icons/heart.png" alt=""><?=$core->formatNumber((int)($club['heart_contributed'] ?? 0))?>
          </span>
        </div>
      <?php endif; ?>

      <div class="prof_stat_row">
        <span class="prof_stat_key">
          <img class="price_img" src="/view/image/icons/calendar.png" alt="">
          <span>Дней в игре</span>
        </span>
        <span class="prof_stat_val"><?=$daysInGame?></span>
      </div>
    </div>
  </div></div></div></div></div>
</div>

<!-- ACTIONS WITH PLAYER -->
<div class="marea mt5">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/send?id=<?=$userId?>" class="mb_ttl post"><span>Написать и подарить</span><span class="mbtn_meta">Почта</span></a>
    </div></div></div>
    <?php if (!$isFriend): ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/friend_list?add=<?=$userId?>" class="mb_ttl happy"><span>Добавить в друзья</span></a>
      </div></div></div>
    <?php else: ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/friend_list" class="mb_ttl happy"><span>Друзья</span><span class="mbtn_meta ready">В друзьях</span></a>
      </div></div></div>
    <?php endif; ?>
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/view_profile?pet_id=<?=$userId?>&amp;toggle_ignore=1" class="mb_ttl black_list <?=$isIgnored ? 'c_green' : ''?>">
        <span><?=$isIgnored ? 'Убрать из чёрного списка' : 'В чёрный список'?></span>
      </a>
    </div></div></div>
  </div></div></div></div></div>
</div>

<!-- PLAYER SECTIONS WITH RIGHT-ALIGNED COUNTERS -->
<div class="marea mt5">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/food_play?id=<?=$userId?>&amp;back=view_profile?pet_id=<?=$userId?>" class="mb_ttl food_play"><span>Еда и игры</span><span class="mbtn_meta"><?=$foodPlayCount?></span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_train?pet_id=<?=$userId?>" class="mb_ttl train"><span>Тренировка</span><span class="mbtn_meta">Гламур <?=$all_train?></span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_gifts?pet_id=<?=$userId?>" class="mb_ttl gifts"><span>Подарки</span><span class="mbtn_meta"><?=$all_gifts?></span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_assistants?pet_id=<?=$userId?>" class="mb_ttl assistants"><span>Работники</span><span class="mbtn_meta">Ур. <?=$all_assi?></span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_jewels?pet_id=<?=$userId?>" class="mb_ttl jewels"><span>Драгоценности</span><span class="mbtn_meta">Ур. <?=$all_j?></span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_garden?pet_id=<?=$userId?>" class="mb_ttl garden"><span>Зимний сад</span><span class="mbtn_meta">Ур. <?=$all_f?></span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_medals?pet_id=<?=$userId?>" class="mb_ttl medal"><span>Медали</span><span class="mbtn_meta"><?=$all_medal?> / 9</span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_cups?pet_id=<?=$userId?>" class="mb_ttl achieve"><span>Награды</span><span class="mbtn_meta"><?=$all_cup?> / 33</span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_collections?pet_id=<?=$userId?>" class="mb_ttl collection"><span>Коллекции</span><span class="mbtn_meta">Арт. <?=$all_collections?></span></a></div></div></div>
  </div></div></div></div></div>
</div>
