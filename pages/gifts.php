<?php
  $gFlashOk = $_SESSION['flash_ok'] ?? null;
  $gFlashErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
  $okMsg = !empty($giftSuccess) ? $giftSuccess : $gFlashOk;
  $errMsg = !empty($giftError) ? $giftError : $gFlashErr;
  $giftsBackUrl = $_my ? '/profile' : ('/view_profile?pet_id=' . (int)$user['id']);
?>
<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc"><?=$controlMode ? 'Редактирование подарков' : ('Подарки (' . (int)$all_gifts . ')')?></div>
  </div>
</div>

<?php if (!empty($okMsg)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($okMsg)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($errMsg)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($errMsg)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php
  $count = 0;
  foreach ($list as $gift):
    $from = isset($gift['from_name']) ? [
      'id'   => (int)$gift['from'],
      'name' => $gift['from_name'],
      'pet'  => isset($gift['from_pet']) ? (int)$gift['from_pet'] : 1,
    ] : $core->getUser($gift['from'], null, false);
    if (!$from) {
      $from = ['id' => 0, 'name' => 'Система', 'pet' => 1];
    }
    $count++;
?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4" style="text-align: left;">
      <div class="ui_row_meta_line mb5">
        <span class="span1_gift c_orange4">
          От
          <?php if ((int)$from['id'] > 0): ?>
            <img class="price_img" src="<?=\core\Races::getSmallAvatar((int)$from['pet'])?>" alt="">
            <a class="pet_name ib c_orange4 font_15 bold" href="/view_profile?pet_id=<?=(int)$from['id']?>"><?=\core\Security::escape($from['name'])?></a>
          <?php else: ?>
            <span class="pet_name ib c_orange4 font_15 bold"><?=\core\Security::escape($from['name'])?></span>
          <?php endif; ?>
        </span>
        <span class="c_gray font_12 nowrap"><?=$core->formatDate($gift['time'])?></span>
      </div>
      <?php
        $rareVal = (float)($gift['rare'] ?? 0);
        $rareFmt = $rareVal > 0 ? rtrim(rtrim(number_format($rareVal, 3, '.', ''), '0'), '.') : '0';
      ?>
      <div class="center m-gift" style="background-color: <?=$gifts->getGradientColor($rareVal * 100)?>;">
        <img src="/view/image/item/present<?=(int)$gift['giftid']?>.png" style="width: 60px;" alt="">
        <br><span>Редкость: <?=$rareFmt?></span>
        <?=$gift['text'] != '' ? '<div>' . $core->lowBB($gift['text']) . '</div>' : ''?>
      </div>
      <?php if ($controlMode): ?>
        <div class="cntr mt5">
          <form method="POST" action="/gifts?control=1" class="inline_form">
            <?=\core\Security::csrfField()?>
            <input type="hidden" name="del_gift" value="<?=(int)$gift['id']?>">
            <button type="submit" class="bbtn_submit compact">
              <span class="bbtn_red"><span class="br"><span class="bc plr5">Удалить подарок</span></span></span>
            </button>
          </form>
        </div>
      <?php endif; ?>
    </div></div></div></div></div>
  </div>
<?php endforeach; ?>

<?php if ($count <= 0): ?>
  <div class="msg mrg_msg1 mt5 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p5 c_gray font_13">
      Питомец ещё не получал подарков
    </div></div></div></div></div>
  </div>
<?php elseif ($maxpage > 1): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <?=$core::renderPagination($page_num, $maxpage, '/gifts' . ($_my ? ($controlMode ? '?control=1' : '') : ('?id=' . (int)$user['id'])))?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <?php if ($_my && $count > 0): ?>
      <?php if ($controlMode): ?>
        <div class="mbtn"><div class="mb_r"><div class="mb_c">
          <a href="/gifts" class="mb_ttl ok"><span>Готово</span></a>
        </div></div></div>
      <?php else: ?>
        <div class="mbtn"><div class="mb_r"><div class="mb_c">
          <a href="/gifts?control=1" class="mb_ttl ok"><span>Редактирование</span></a>
        </div></div></div>
      <?php endif; ?>
    <?php endif; ?>
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="<?=$giftsBackUrl?>" class="mb_ttl back"><span>Назад</span></a>
    </div></div></div>
  </div></div></div></div></div>
</div>
