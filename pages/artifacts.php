<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc">Мои Артефакты</div></div></div>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 tab_bar">
    <a class="online_link0" href="/collections">Коллекции</a>
    <img src="/view/img/ico16-separator.png" class="mlr5 vm" width="16" height="16" alt="|">
    <a class="online_link1" href="/artifacts">Артефакты</a>
  </div></div></div></div></div>
</div>

<?php if (!empty($success)): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
      <span class="succes"><?=htmlspecialchars($success)?></span>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
      <span class="warning"><?=htmlspecialchars($error)?></span>
    </div></div></div>
  </div>
<?php endif; ?>

<?php foreach ($artifacts as $cid => $art): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="ui_row">
        <div class="ui_row_ico">
          <img src="<?=$art['isAssembled'] ? $art['img'] : $art['grayImg']?>" alt="">
        </div>
        <div class="ui_row_body">
          <div class="ui_row_title green_dark">
            <?=htmlspecialchars($art['name'])?>
            <?php if ($art['isAssembled']): ?>
              <span class="orange_dark2 font_12"> (<?=$art['level']?>/<?=$art['maxLevel']?>)</span>
            <?php endif; ?>
          </div>
          <div class="ui_row_sub">
            <?php if ($art['isAssembled']): ?>
              +<img class="price_img" src="/view/image/icons/beauty.png" alt=""><b><?=$art['beauty']?></b> к красоте
            <?php else: ?>
              Из «<?=htmlspecialchars($art['collName'])?>» &middot; <span class="c_gray">не собран</span>
            <?php endif; ?>
          </div>
        </div>
        <div class="ui_row_act">
          <?php if ($art['canUpgrade']): ?>
            <a href="/artifacts?collect=<?=$cid?>" class="bbtn">
              <span class="br"><span class="bc"><?=$art['isAssembled'] ? 'Улучшить' : 'Собрать'?></span></span>
            </a>
          <?php elseif ($art['isAssembled'] && $art['level'] >= $art['maxLevel']): ?>
            <span class="c_green bold font_12">Макс.</span>
          <?php else: ?>
            <a href="/collection?id=<?=$cid?>" class="ui_row_link">Коллекция &raquo;</a>
          <?php endif; ?>
        </div>
      </div>
    </div></div></div></div></div>
  </div>
<?php endforeach; ?>

<div class="msg mrg_msg1 mt5 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_13">
    Артефакты дают +<img class="price_img" src="/view/image/icons/beauty.png" alt=""><b><?=$totalBeauty?></b> к красоте.
    Собирай <a href="/collections">коллекции</a> и усиливай артефакты!
  </div></div></div></div></div>
</div>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/collection_changer" class="mb_ttl exchange">Обмен Коллекциями</a></div></div></div>
  </div></div></div></div></div>
</div>
