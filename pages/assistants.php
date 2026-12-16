<?php
  $asFlashOk = $_SESSION['flash_ok'] ?? null;
  $asFlashErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
  $errText = $error != false ? $error : $asFlashErr;
?>
<?php if (!empty($errText)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($errText)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($asFlashOk)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($asFlashOk)?>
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
            <span><?=\core\Security::escape($item['title'])?></span>
            <?php if ($a['level'] > 0): ?>
              <span class="lvl_badge"><img class="price_img" src="/view/image/icons/level.png" alt=""><?=(int)$a['level']?></span>
            <?php else: ?>
              <span class="lvl_badge muted">Не нанят</span>
            <?php endif; ?>
          </div>
          <div class="ui_row_sub">
            <?php if ($a['level'] > 0): ?>
              <?=sprintf($item['desc'], (int)$a['beauty'])?> <img class="price_img" src="/view/image/icons/beauty.png" alt=""><?=$item['unit']?>
            <?php else: ?>
              <?=$item['empty_desc']?>
            <?php endif; ?>
          </div>
        </div>
        <?php if ($_my): ?>
          <div class="ui_row_act">
            <form method="POST" action="/assistants" class="inline_form">
              <?=\core\Security::csrfField()?>
              <input type="hidden" name="up_asst" value="<?=(int)$assiId?>">
              <button type="submit" class="bbtn_submit compact">
                <span class="bbtn"><span class="br"><span class="bc">
                  <?=$a['level'] > 0 ? 'Улучшить' : 'Нанять'?> <img class="price_img" src="/view/image/icons/coin.png" alt=""><?=(int)$a['price']?>
                </span></span></span>
              </button>
            </form>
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
  <div class="marea mt10">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/" class="mb_ttl back"><span>Назад</span></a>
      </div></div></div>
    </div></div></div></div></div>
  </div>
<?php else: ?>
  <div class="marea mt10">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/view_profile?pet_id=<?=(int)$user['id']?>" class="mb_ttl back"><span>Назад</span></a>
      </div></div></div>
    </div></div></div></div></div>
  </div>
<?php endif; ?>
