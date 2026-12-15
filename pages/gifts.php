<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc"><?=$controlMode ? 'Редактирование подарков' : ('Подарки (' . $all_gifts . ')')?></div>
  </div>
</div>

<?php if (!empty($giftSuccess)): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
      <span class="succes"><?=htmlspecialchars($giftSuccess)?></span>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($giftError)): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
      <span class="warning"><?=htmlspecialchars($giftError)?></span>
    </div></div></div>
  </div>
<?php endif; ?>

<?php
  $count = 0;
  foreach ($list as $gift):
    $from = isset($gift['from_name']) ? [
      'id'   => $gift['from'],
      'name' => $gift['from_name'],
      'pet'  => $gift['from_pet'] ?? 1,
    ] : $core->getUser($gift['from'], null, false);
    $count++;
?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4" style="text-align: left;">
      <div class="ui_row_meta_line mb5">
        <span class="span1_gift c_orange4">
          От <a class="pet_name il c_orange4 font_15 bold" href="/profile?id=<?=(int)$from['id']?>">
            <img class="price_img" src="<?=\core\Races::getSmallAvatar((int)$from['pet'])?>" alt="">
            <?=htmlspecialchars($from['name'])?>
          </a>
        </span>
        <span class="c_gray font_12 nowrap"><?=$core->formatDate($gift['time'])?></span>
      </div>
      <div class="center m-gift" style="background-color: <?=$gifts->getGradientColor($gift['rare'] * 100)?>;">
        <img src="/view/image/item/present<?=(int)$gift['giftid']?>.png" style="width: 60px;" alt="">
        <br><span>Редкость: <?=$gift['rare']?></span>
        <?=$gift['text'] != '' ? '<div>' . $core->lowBB($gift['text']) . '</div>' : ''?>
      </div>
      <?php if ($controlMode): ?>
        <div class="cntr mt5">
          <a href="/gifts?del=<?=(int)$gift['id']?>&amp;csrf=<?=\core\Security::getCsrfToken()?>" class="bbtn_red" onclick="return confirm('Удалить этот подарок навсегда?');">
            <span class="br"><span class="bc">Удалить подарок</span></span>
          </a>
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
          <a href="/gifts" class="mb_ttl ok">Готово</a>
        </div></div></div>
      <?php else: ?>
        <div class="mbtn"><div class="mb_r"><div class="mb_c">
          <a href="/gifts?control=1" class="mb_ttl ok">Редактирование</a>
        </div></div></div>
      <?php endif; ?>
    <?php endif; ?>
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/profile<?=$dop_href?>" class="mb_ttl back">Назад</a>
    </div></div></div>
  </div></div></div></div></div>
</div>
