<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc"><?=$type === 0 ? 'Хочу получить' : 'Отдам взамен'?></div></div></div>

<?php foreach ($collections as $cid => $col): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="bold green_dark mb5 font_15"><?=htmlspecialchars($col['name'])?></div>
      <?php for ($p = 1; $p <= 8; $p++): ?>
        <?php
          $part = $col['parts'][$p];
          if ($type === 1 && $part['count'] < 1) continue; // For give, must own at least 1
        ?>
        <div class="pb5 pt5 font_14" style="border-bottom: 1px dotted #8b5a2b;">
          <a class="tdn" href="/collection_changer_select?type=<?=$type?>&amp;col=<?=$cid?>&amp;part=<?=$p?>">
            <img class="item_icon vm mr5" style="width:24px;height:24px;" src="<?=$part['img']?>">
            <span class="bold orange_dark2"><?=htmlspecialchars($part['name'])?></span>
            <?php if ($part['count'] > 0): ?>
              <span class="c_gray font_12">(в наличии: <?=$part['count']?>)</span>
            <?php endif; ?>
          </a>
        </div>
      <?php endfor; ?>
    </div></div></div></div></div>
  </div>
<?php endforeach; ?>

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
  <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/collection_changer" class="mb_ttl back">Назад в обменник</a></div></div></div>
</div></div></div></div></div>
