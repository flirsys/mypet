<?php if ($error != false): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
      <span class="warning"><?=htmlspecialchars($error)?></span>
    </div></div></div>
  </div>
<?php endif; ?>

<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc"><span class="orange_dark"><?=$_my ? 'Ларец с драгоценностями' : ('Драгоценности — ' . htmlspecialchars($user['name']))?></span></div>
  </div>
</div>

<?php if ($add != false && $error == false): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
      <div class="mb3">Собрать камень «<b><?=htmlspecialchars($jewels[$add]['name'] ?? '')?></b>»?</div>
      <a href="/jewels?add=<?=(int)$add?>&amp;confirm" class="bbtn mt5 mb5">
        <span class="br"><span class="bc">
          <img class="price_img" src="/view/image/icons/check_white.png" alt="">
          Да, за <img class="price_img" src="/view/image/icons/coin.png" alt=""><?=(int)$price?>
        </span></span>
      </a>
      <div class="font_12 orange_dark2 mt3">
        Добавит +<img src="/view/image/icons/beauty.png" class="price_img" alt=""><b>2</b> красоты (спишет 5 частей)
      </div>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if ($_my && $need_parts == true): ?>
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_13">
      <span class="succes bold">Есть камни для сборки!</span> Нажмите «Собрать» у готового самоцвета.
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<?php foreach ($jewels as $idx => $j): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="ui_row">
        <div class="ui_row_ico">
          <img class="<?=$j['lvl'] <= 0 ? 'ui_ico_dim' : ''?>" src="<?=$j['img']?>" style="max-height:36px;" alt="">
        </div>
        <div class="ui_row_body">
          <div class="ui_row_title">
            <?=htmlspecialchars($j['name'])?>
            <span class="orange_dark2 font_12"> +<img src="/view/image/icons/beauty.png" class="price_img" alt=""><?=2 * $j['lvl']?></span>
            <?php if ($j['lvl'] > 0): ?>
              <span class="c_gray font_12">(ур. <?=$j['lvl']?>)</span>
            <?php endif; ?>
          </div>
          <?php if ($j['lvl'] > 0): ?>
            <div class="shelf_slots">
              <?php for ($slot = 0; $slot < 4; $slot++): ?>
                <?php if ($j[$slot] > 0): ?>
                  <img src="<?=$j['img']?>" height="<?=min(30, 14 + $j[$slot] * 2)?>" alt="">
                <?php endif; ?>
              <?php endfor; ?>
            </div>
          <?php endif; ?>
          <div class="ui_row_sub">
            <img src="<?=$j['img']?>" class="price_img" height="14" alt="">
            Части: <b class="<?=$j['need_parts'] ? 'c_green' : ''?>"><?=$j['parts']?> / 5</b>
          </div>
        </div>
        <?php if ($_my): ?>
          <div class="ui_row_act">
            <?php if ($j['need_parts']): ?>
              <a href="/jewels?add=<?=$idx?>" class="bbtn">
                <span class="br"><span class="bc"><img class="price_img" src="/view/image/icons/plus3.png" width="14" alt=""> Собрать</span></span>
              </a>
            <?php else: ?>
              <a class="shelf_wait" href="/jewels?add=<?=$idx?>" title="Нужно 5 частей">
                <img src="/view/image/icons/plus2.png" width="22" height="22" alt="">
                <span>ещё <?=max(1, 5 - $j['parts'])?></span>
              </a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </div></div></div></div></div>
  </div>
<?php endforeach; ?>

<div class="msg mrg_msg1 mt5 c_brown3">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_12">
    Каждые 5 частей складываются в камень (+2 красоты). Части находятся на <a href="/travel" class="darkgreen_link">Прогулках</a> и Выставках.
  </div></div></div></div></div>
</div>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <?php if ($_my): ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/travel" class="mb_ttl travel">На Прогулку за камнями</a></div></div></div>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/" class="mb_ttl back">Назад</a></div></div></div>
    <?php else: ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_profile?pet_id=<?=(int)$user['id']?>" class="mb_ttl back">Назад в профиль</a></div></div></div>
    <?php endif; ?>
  </div></div></div></div></div>
</div>
