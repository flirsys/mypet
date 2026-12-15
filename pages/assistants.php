<?php if ($error != false): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
      <span class="warning"><?=htmlspecialchars($error)?></span>
    </div></div></div>
  </div>
<?php endif; ?>

<div class="ttl lgreen mrg_ttl mt10 mb10">
  <div class="tr">
    <div class="tc">Работники</div>
  </div>
</div>

<?php foreach ($assistants as $assiId => $item):
  $a = $item['stats'];
?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="ui_row">
        <div class="ui_row_ico">
          <img src="<?=$item['img']?>" alt="">
        </div>
        <div class="ui_row_body">
          <div class="ui_row_title">
            <?=htmlspecialchars($item['title'])?>
            <?php if ($a['level'] > 0): ?>
              <span class="c_green font_12"> +<img class="price_img" src="/view/image/icons/beauty.png" alt=""><?=$a['beauty']?>%</span>
            <?php endif; ?>
          </div>
          <div class="ui_row_sub">
            <?php if ($a['level'] > 0): ?>
              <?=sprintf($item['desc'], $a['beauty'])?> <img class="price_img" src="/view/image/icons/beauty.png" alt=""><?=$item['unit']?>
              &middot; <b>Ур. <?=$a['level']?></b>
            <?php else: ?>
              <span class="c_gray">Не нанят</span> &middot; <?=$item['empty_desc']?>
            <?php endif; ?>
          </div>
        </div>
        <?php if ($_my): ?>
          <div class="ui_row_act">
            <a href="/assistants?up=<?=$assiId?>" class="bbtn">
              <span class="br"><span class="bc">
                <?=$a['level'] > 0 ? 'Ап' : 'Нанять'?> <img class="price_img" src="/view/image/icons/coin.png" alt=""><?=$a['price']?>
              </span></span>
            </a>
          </div>
        <?php endif; ?>
      </div>
    </div></div></div></div></div>
  </div>
<?php endforeach; ?>

<?php if ($_my): ?>
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_12">
      Работники нанимаются один раз и остаются с вами навсегда. Тренируйте их, чтобы получать больше красоты.
    </div></div></div></div></div>
  </div>
<?php else: ?>
  <div class="marea mt10">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/profile?id=<?=(int)$user['id']?>" class="mb_ttl back">Назад</a>
      </div></div></div>
    </div></div></div></div></div>
  </div>
<?php endif; ?>
