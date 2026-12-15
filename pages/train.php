<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">Тренировка навыков</div>
  </div>
</div>

<div class="msg mrg_msg1 mt10 c_brown3">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p5">
    <span class="train_glamour">Гламур: <b><img class="price_img" src="/view/image/icons/glamour.png" alt=""><?=$glamour?></b></span>
  </div></div></div></div></div>
</div>

<?php if (!empty($error)): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
      <span class="warning">Вам не хватает <img src="/view/image/icons/<?=$error[0]?>.png" class="price_img" alt=""><?=$error[1]?></span>
    </div></div></div>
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
      'desc'  => 'Поляна <b>+' . (int)$glade[3][0] . '%</b> &middot; Снежки уворот <b>+' . (int)$glade[3][1] . '%</b> &middot; Скачки буст',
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
            <?=$sc['title']?>
            <span class="c_green font_12">+<img src="/view/image/icons/beauty.png" class="price_img" alt=""><?=(int)$d[1]?></span>
            <span class="c_gray font_12">(ур. <?=(int)$d[0]?>)</span>
          </div>
          <div class="ui_row_sub"><?=$sc['desc']?></div>
        </div>
        <?php if ($_my): ?>
          <div class="ui_row_act">
            <a href="/train?up=<?=$sc['key']?>" class="bbtn">
              <span class="br"><span class="bc">
                Ап <img src="/view/image/icons/<?=$d[2][0]?>.png" class="price_img" alt=""><?=$core->formatNumber((int)$d[2][1])?>
              </span></span>
            </a>
          </div>
        <?php endif; ?>
      </div>
    </div></div></div></div></div>
  </div>
<?php endforeach; ?>

<?php if ($_my): ?>
  <div class="msg mrg_msg1 mt5 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_12">
      Каждая тренировка даёт +2 к красоте и +1 к гламуру (ловкость дополнительно усиливает Поляну, Снежки и Скачки).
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
