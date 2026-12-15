<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc"><?=$type === 0 ? 'Хочу получить' : 'Отдам взамен'?></div></div></div>

<?php
  $renderedAnyPart = false;
  foreach ($collections as $cid => $col):
    $visibleParts = [];
    for ($p = 1; $p <= 8; $p++) {
      $part = $col['parts'][$p];
      if ($type === 1 && (int)$part['count'] < 1) continue;
      $visibleParts[$p] = $part;
    }
    if (empty($visibleParts)) continue;
    $renderedAnyPart = true;
?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="bold green_dark mb5 font_15"><?=\core\Security::escape($col['name'])?></div>
      <?php $vIdx = 0; foreach ($visibleParts as $p => $part): ?>
        <?php if ($vIdx++ > 0): ?><div class="hr mar4tb"></div><?php endif; ?>
        <div class="ui_row">
          <div class="ui_row_body">
            <a class="tdn" href="/collection_changer_select?type=<?=(int)$type?>&amp;col=<?=(int)$cid?>&amp;part=<?=(int)$p?>">
              <img class="price_img" style="width:24px;height:24px;" src="<?=$part['img']?>" alt="">
              <span class="bold orange_dark2"><?=\core\Security::escape($part['name'])?></span>
            </a>
          </div>
          <?php if ((int)$part['count'] > 0): ?>
            <div class="ui_row_act">
              <span class="c_gray font_12">в наличии: <?=(int)$part['count']?></span>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div></div></div></div></div>
  </div>
<?php endforeach; ?>

<?php if (!$renderedAnyPart): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="marea_empty">У вас пока нет ни одной части коллекций для обмена.</div>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/collection_changer" class="mb_ttl back"><span>Назад в обменник</span></a></div></div></div>
  </div></div></div></div></div>
</div>
