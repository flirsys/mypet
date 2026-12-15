<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <table class="pet_profile">
      <tbody>
        <tr>
          <td>
            <a href="/view_gear?pet_id=<?=$userId?>"><img class="item_icon" src="/view/image/item/<?=$gearIcons[1]?>.png" alt=""></a>
          </td>
          <td rowspan="3" colspan="2">
            <img class="ava_prof" src="/view/image/avatar<?=$user['pet']?>.png" alt="Pet Avatar">
          </td>
          <td>
            <a href="/view_gear?pet_id=<?=$userId?>"><img class="item_icon" src="/view/image/item/<?=$gearIcons[2]?>.png" alt=""></a>
          </td>
        </tr>
        <tr>
          <td>
            <a href="/view_gear?pet_id=<?=$userId?>"><img class="item_icon" src="/view/image/item/<?=$gearIcons[3]?>.png" alt=""></a>
          </td>
          <td>
            <a href="/view_gear?pet_id=<?=$userId?>"><img class="item_icon" src="/view/image/item/<?=$gearIcons[4]?>.png" alt=""></a>
          </td>
        </tr>
        <tr>
          <td>
            <a href="/view_gear?pet_id=<?=$userId?>"><img class="item_icon" src="/view/image/item/<?=$gearIcons[5]?>.png" alt=""></a>
          </td>
          <td>
            <a href="/view_gear?pet_id=<?=$userId?>"><img class="item_icon" src="/view/image/item/<?=$gearIcons[6]?>.png" alt=""></a>
          </td>
        </tr>
      </tbody>
    </table>
  </div></div></div></div></div>
</div>

<div class="msg mrg_msg1 mt5 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 omin_medals">
    <?php for ($m = 1; $m <= min(4, max(1, $all_medal)); $m++): ?>
      <a href="/view_medals?pet_id=<?=$userId?>"><img class="item_icon" src="/view/image/item/medal<?=$m?>.png" alt=""></a>
    <?php endfor; ?>
  </div></div></div></div></div>
</div>

<div class="msg mrg_msg1 mt5 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 omin_medals">
    <?php
      $cupLimit = $cupsExpanded ? min(33, max(1, $all_cup)) : min(4, max(1, $all_cup));
      for ($c = 1; $c <= $cupLimit; $c++):
        $cName = $cup_list[$c]['name'] ?? 'cup1';
    ?>
      <a href="/view_cups?pet_id=<?=$userId?>"><img class="item_icon" src="/view/image/item/<?=$cName?>.png" alt=""></a>
    <?php endfor; ?>
    <?php if (!$cupsExpanded && $all_cup > 4): ?>
      <br><a class="pad_5r expand_link" href="/view_profile?pet_id=<?=$userId?>&amp;cups=1"><img class="vt" src="/view/image/icons/arrow_down_small.png" alt=""><span>развернуть</span><img class="vt" src="/view/image/icons/arrow_down_small.png" alt=""></a>
    <?php endif; ?>
  </div></div></div></div></div>
</div>

<div class="msg mrg_msg1 mt5 c_brown4"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4"><div class="item">
  <a href="/view_home?pet_id=<?=$userId?>"><img src="/view/image/myhome<?=min(5, max(0, (int)floor($houseStars)))?>.png" height="48" alt=""></a>
  <div class="text_item">
    <div><a class="home_link" href="/view_home?pet_id=<?=$userId?>"><?=htmlspecialchars($houseName)?></a> <span class="text_vmenu nwr">(<?=min(12, (int)floor($houseLevel / 10))?> из 12)</span></div>
    <span class="nowrap">
      <?php for ($s = 1; $s <= 5; $s++): ?>
        <img class="price_img" src="/view/image/icons/star<?=$s <= $houseStars ? '3' : ($s - 1 <= $houseStars ? '2' : '1')?>.png" alt="*">
      <?php endfor; ?>
    </span>
  </div>
</div></div></div></div></div></div></div>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="left font_14 pet_profile_stat">
      <div class="stat_item">
        <img class="price_img" src="/view/image/avatar_s<?=$user['pet']?>.png?v=2" alt=""> <?=htmlspecialchars($user['name'])?>, <?=$user['level']?> уровень
      </div>
      <div class="stat_item"><span class="nowrap"><img class="price_img" src="/view/image/icons/calendar.png" alt=""> Посл. вход: </span><span class="c_red"><?=date('d M Y', $user['online_time'] ?? time())?></span></div>
      <div class="stat_item">
        <img src="/view/image/icons/about.png" alt="" class="price_img"> <a href="/view_anketa?pet_id=<?=$userId?>" class="darkgreen_link"> О&nbsp;себе:</a> <?=htmlspecialchars($bio_me !== '' ? $bio_me : 'Ничего')?>
      </div>
      <div class="stat_item"><img class="price_img" src="/view/image/icons/beauty.png" alt=""> Красота: <?=$user['beauty']?></div>
      <?php if ($club): ?>
        <div class="stat_item">
          <img class="price_img" src="/view/image/icons/club.png" alt=""> Клуб: <a class="darkgreen_link td_un" href="/club?id=<?=$club['id']?>"><?=htmlspecialchars($club['name'])?></a>,
          <?php if ($canAssign): ?>
            <a class="darkgreen_link nwr td_un" href="/assign?pet_id=<?=$userId?>"><?=\core\Club::$roleNames[(int)$club['user_role']] ?? 'Участник'?></a>
          <?php else: ?>
            <span class="c_brown3"><?=\core\Club::$roleNames[(int)$club['user_role']] ?? 'Участник'?></span>
          <?php endif; ?>
        </div>
        <div class="stat_item">
          <img class="price_img" src="/view/image/icons/balloons.png" alt=""> Верность клубу: <?=$loyalty?>%
        </div>
        <div class="stat_item">
          <img class="price_img" src="/view/image/icons/calendar.png" alt=""> Дней в клубе: <?=$daysInClub?>
        </div>
        <div class="stat_item">
          <img src="/view/img/icons/pggybank.png" class="price_img" height="20" alt=""> Внесено в клуб: <img class="price_img" src="/view/image/icons/coin.png" alt=""><?=number_format($club['coin_contributed'] ?? 0)?>
        </div>
        <div class="stat_item">
          <img src="/view/img/icons/pggybank.png" class="price_img" height="20" alt=""> Внесено в клуб: <img class="price_img" src="/view/image/icons/heart.png" alt=""><?=$core->formatNumber($club['heart_contributed'] ?? 0)?>
        </div>
      <?php endif; ?>
      <div class="stat_item">
        <img class="price_img" src="/view/image/icons/calendar.png" alt=""> Дней в игре: <?=$daysInGame?>
      </div>
      <div class="stat_item"><img class="price_img" src="/view/image/icons/show.png" alt=""> Звание: <?=htmlspecialchars($showTitle)?></div>
    </div>
  </div></div></div></div></div>
</div>

<div class="marea mt5">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/send?id=<?=$userId?>" class="mb_ttl post">Отправить почту</a></div></div></div>
    <?php if ($userId !== (int)($core->user['id'] ?? 0)): ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/friend_list?add=<?=$userId?>" class="mb_ttl friends">Добавить в друзья</a></div></div></div>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_profile?pet_id=<?=$userId?>&amp;toggle_ignore=1" class="mb_ttl black_list <?=$isIgnored ? 'c_green' : ''?>"><?=$isIgnored ? 'Убрать из черного списка' : 'В черный список'?></a></div></div></div>
    <?php endif; ?>
  </div></div></div></div></div>
</div>

<div class="marea mt5">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/food_play?id=<?=$userId?>&amp;back=view_profile?pet_id=<?=$userId?>" class="mb_ttl food_play">Еда и игры (<?=$foodPlayCount?>)</a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_train?pet_id=<?=$userId?>" class="mb_ttl train">Тренировка (<?=$all_train?>)</a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_gifts?pet_id=<?=$userId?>" class="mb_ttl gifts">Подарки (<?=$all_gifts?>)</a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_assistants?pet_id=<?=$userId?>" class="mb_ttl assistants">Работники (<?=$all_assi?>)</a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_jewels?pet_id=<?=$userId?>" class="mb_ttl jewels">Драгоценности <span class="text_vmenu nwr">(<?=$all_j?>)</span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_garden?pet_id=<?=$userId?>" class="mb_ttl garden">Зимний сад <span class="text_vmenu nwr">(<?=$all_f?>)</span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_medals?pet_id=<?=$userId?>" class="mb_ttl medal">Медали <span class="text_vmenu nwr">(<?=$all_medal?>)</span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_cups?pet_id=<?=$userId?>" class="mb_ttl achieve">Награды <span class="text_vmenu nwr">(<?=$all_cup?>)</span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_collections?pet_id=<?=$userId?>" class="mb_ttl collection">Коллекции <span class="text_vmenu nwr">(<?=$all_collections?>)</span></a></div></div></div>
  </div></div></div></div></div>
</div>
