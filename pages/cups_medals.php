<?php
  $backUrl = $_my ? '/profile' : ('/view_profile?pet_id=' . (int)$user['id']);
  $idsToShow = [];
  if ($type === 'cups') {
    for ($i = 1; $i <= min(33, (int)$my_); $i++) {
      if (isset($list[$i])) $idsToShow[] = $i;
    }
  } else {
    if (!isset($claimedMedalIds)) {
      $claimedMedalIds = (new \core\TaskManager())->getClaimedMedalIds((int)$user['id']);
    }
    foreach ($claimedMedalIds as $mId) {
      $mId = (int)$mId;
      if (isset($list[$mId])) $idsToShow[] = $mId;
    }
    sort($idsToShow);
  }
?>
<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">Кубки и медали</div>
  </div>
</div>

<div class="msg mrg_msg1 mt10 mb10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="tab_bar">
      <a class="online_link<?=$type === 'cups' ? '1' : '0'?>" href="<?=$dop_href?>type=cups">Кубки</a>
      <img src="/view/img/ico16-separator.png" width="16" height="16" alt="|">
      <a class="online_link<?=$type === 'medals' ? '1' : '0'?>" href="<?=$dop_href?>type=medals">Медали</a>
    </div>
  </div></div></div></div></div>
</div>

<?php
  $count = 0;
  $beauty = 0;
  $heart = 0;
  $exp = 0;
  foreach ($idsToShow as $i):
    $count++;
    if ($type === 'cups') {
      $beauty += (int)$list[$i]['beauty'];
    } else {
      $heart += (int)$list[$i]['heart'];
      $exp += (int)$list[$i]['exp'];
    }
?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="ui_row">
        <div class="ui_row_ico">
          <img src="/view/image/item/<?=$list[$i]['name']?>.png" alt="">
        </div>
        <div class="ui_row_body">
          <div class="ui_row_title"><?=\core\Security::escape($list[$i]['ru'])?></div>
          <div class="ui_row_sub">
            <?php if ($type === 'cups'): ?>
              +<img class="price_img" src="/view/image/icons/beauty.png" alt=""><?=(int)$list[$i]['beauty']?>% к красоте
            <?php else: ?>
              +<img class="price_img" src="/view/image/icons/heart.png" alt=""><?=(int)$list[$i]['heart']?>% к сердечкам, +<img class="price_img" src="/view/image/icons/expirience.png" alt=""><?=(int)$list[$i]['exp']?>% к опыту
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div></div></div></div></div>
  </div>
<?php endforeach; ?>

<?php if ($count <= 0): ?>
  <div class="msg mrg_msg1 mt5 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      Питомец ещё не <?=$type === 'cups' ? 'выигрывал кубков' : 'получал медалей'?>.
    </div></div></div></div></div>
  </div>
<?php else: ?>
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <?=$type === 'cups' ? 'Кубки' : 'Медали'?> дают бонус:
      <?php if ($type === 'cups'): ?>
        <b>+<img class="price_img" src="/view/image/icons/beauty.png" alt=""><?=$beauty?>% к красоте</b>
      <?php else: ?>
        <b>+<img class="price_img" src="/view/image/icons/heart.png" alt=""><?=$heart?>% к сердечкам</b> и <b>+<img class="price_img" src="/view/image/icons/expirience.png" alt=""><?=$exp?>% к опыту</b>
      <?php endif; ?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <?php if ($_my && $type === 'cups' && (int)$core->user['level'] >= \core\Core::getLevelGate('show')): ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/show" class="mb_ttl achieve"><span>Участвовать в выставках</span></a>
      </div></div></div>
    <?php elseif ($_my && $type === 'medals'): ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/task?type=single" class="mb_ttl quest"><span>Задания на медали</span></a>
      </div></div></div>
    <?php endif; ?>
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="<?=$backUrl?>" class="mb_ttl back"><span>Назад</span></a>
    </div></div></div>
  </div></div></div></div></div>
</div>
