<?php
  $trFlashOk = $_SESSION['flash_ok'] ?? null;
  $trFlashErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
?>
<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">Тренировка навыков</div>
  </div>
</div>

<div class="msg mrg_msg1 mt10 c_brown3">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p5">
    <span class="train_glamour">Гламур: <b><img class="price_img" src="/view/image/icons/glamour.png" alt=""><?=(int)$glamour?></b></span>
  </div></div></div></div></div>
</div>

<?php if (!empty($error)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?php if (is_array($error)): ?>
        Вам не хватает <img src="/view/image/icons/<?=$error[0]?>.png" class="price_img" alt=""><?=(int)$error[1]?>
      <?php else: ?>
        <?=\core\Security::escape((string)$error)?>
      <?php endif; ?>
    </div></div></div>
  </div>
<?php elseif (!empty($trFlashErr)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4"><?=\core\Security::escape($trFlashErr)?></div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($trFlashOk)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4"><?=\core\Security::escape($trFlashOk)?></div></div></div>
  </div>
<?php endif; ?>

<?php
  $skillCards = [
    [
      'key'   => 'cloth',
      'title' => 'Одежда',
      'img'   => '/view/image/item/king1.png',
      'data'  => $cloth,
      'desc'  => 'Одежда даёт +<img class="price_img" src="/view/image/icons/beauty.png" alt="">' . (int)$cloth[1] . ' красоты',
    ],
    [
      'key'   => 'accessory',
      'title' => 'Аксессуары',
      'img'   => '/view/image/item/king2.png',
      'data'  => $accessory,
      'desc'  => 'Аксессуары дают +<img class="price_img" src="/view/image/icons/beauty.png" alt="">' . (int)$accessory[1] . ' красоты',
    ],
    [
      'key'   => 'style',
      'title' => 'Украшения',
      'img'   => '/view/image/item/king3.png',
      'data'  => $style,
      'desc'  => 'Украшения дают +<img class="price_img" src="/view/image/icons/beauty.png" alt="">' . (int)$style[1] . ' красоты',
    ],
    [
      'key'   => 'glade',
      'title' => 'Ловкость',
      'img'   => '/view/image/item/present12.png',
      'data'  => $glade,
      'desc'  => '<div class="bonus_list">'
        . '<div class="bonus_item"><img class="price_img" src="/view/image/icons/glade.png" width="14" height="14" alt=""><span>Поляна: <b>+' . (int)$glade[3][0] . '%</b> к шансу</span></div>'
        . '<div class="bonus_item"><img class="price_img" src="/view/image/event/snow.png" width="14" height="14" alt=""><span>Снежки: <b>+' . (int)$glade[3][1] . '%</b> уворот</span></div>'
        . '<div class="bonus_item"><img class="price_img" src="/view/image/icons/horse.png" width="14" height="14" alt=""><span>Скачки: ускорение</span></div>'
        . '</div>',
    ],
  ];
?>

<?php foreach ($skillCards as $sc): $d = $sc['data']; ?>
  <div class="msg mrg_msg1 mt5 c_brown">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="ui_row">
        <div class="ui_row_ico">
          <img src="<?=$sc['img']?>" width="48" height="48" alt="">
        </div>
        <div class="ui_row_body">
          <div class="ui_row_title">
            <span><?=$sc['title']?></span>
            <span class="lvl_badge"><img class="price_img" src="/view/image/icons/level.png" alt=""><?=(int)$d[0]?></span>
          </div>
          <div class="ui_row_sub"><?=$sc['desc']?></div>
        </div>
        <?php if ($_my): ?>
          <div class="ui_row_act">
            <form method="POST" action="/train" class="inline_form">
              <?=\core\Security::csrfField()?>
              <input type="hidden" name="up_skill" value="<?=$sc['key']?>">
              <button type="submit" class="bbtn_submit compact">
                <span class="bbtn"><span class="br"><span class="bc">
                  Улучшить <img src="/view/image/icons/<?=$d[2][0]?>.png" class="price_img" alt=""><?=$core->formatNumber((int)$d[2][1])?>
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
  <div class="msg mrg_msg1 mt5 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_12">
      Каждая тренировка даёт +1 к гламуру; навыки одежды, аксессуаров и украшений дают +2 к красоте за каждый надетый слот (Ловкость усиливает Поляну, Снежки и Скачки).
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
