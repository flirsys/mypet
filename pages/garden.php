<?php
  $garFlashOk = $_SESSION['flash_ok'] ?? null;
  $garFlashErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
  $errText = $error != false ? $error : $garFlashErr;
?>
<?php if (!empty($errText)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($errText)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($garFlashOk)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($garFlashOk)?>
    </div></div></div>
  </div>
<?php endif; ?>

<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc"><span class="orange_dark"><?=$_my ? 'Зимний сад' : ('Сад: ' . \core\Security::escape($user['name']))?></span></div>
  </div>
</div>

<?php if ($add != false && $error == false): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <div class="mb3">Полить цветок «<b><?=\core\Security::escape($flowers[$add]['name'] ?? '')?></b>»?</div>
      <div class="confirm_actions">
        <form method="POST" action="/garden" class="inline_form">
          <?=\core\Security::csrfField()?>
          <input type="hidden" name="confirm_add" value="<?=(int)$add?>">
          <button type="submit" class="bbtn_submit compact">
            <span class="bbtn"><span class="br"><span class="bc plr5">
              <img class="price_img" src="/view/image/icons/check_white.png" alt="">
              Да, за <img class="price_img" src="/view/image/icons/coin.png" alt=""><?=(int)$price?>
            </span></span></span>
          </button>
        </form>
        <a href="/garden" class="bbtn_red"><span class="br"><span class="bc plr5">Отмена</span></span></a>
      </div>
      <div class="font_12 orange_dark2 mt5">
        Добавит +<img src="/view/image/icons/beauty.png" class="price_img" alt=""><b>2</b> красоты (спишет 5 семян)
      </div>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if ($_my && $need_parts == true): ?>
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_13">
      <span class="succes bold">Есть семена для посадки!</span> Нажмите «Полить» у готового цветка.
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<?php foreach ($flowers as $idx => $f):
  $stage = $f['lvl'] > 0 ? (int)round(min(max($f[0] / 4, 1), 5)) : 1;
?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="ui_row">
        <div class="ui_row_ico">
          <img class="<?=$f['lvl'] <= 0 ? 'ui_ico_dim' : ''?>" src="/view/image/glade/flower<?=(int)$idx?>_<?=$stage?>.png" style="max-height:42px;" alt="">
        </div>
        <div class="ui_row_body">
          <div class="ui_row_title">
            <span><?=\core\Security::escape($f['name'])?></span>
            <?php if ($f['lvl'] > 0): ?>
              <span class="lvl_badge"><img class="price_img" src="/view/image/icons/level.png" alt=""><?=(int)$f['lvl']?></span>
              <span class="orange_dark2 font_12 nowrap">+<img src="/view/image/icons/beauty.png" class="price_img" alt=""><?=2 * (int)$f['lvl']?></span>
            <?php else: ?>
              <span class="lvl_badge muted">Не выращен</span>
            <?php endif; ?>
          </div>
          <?php if ($f['lvl'] > 1): ?>
            <div class="shelf_slots">
              <?php for ($slot = 0; $slot < 4; $slot++): ?>
                <?php if ($f[$slot] > 0): ?>
                  <img src="/view/image/glade/flower<?=(int)$idx?>_<?=(int)round(min(max($f[$slot] / 4, 1), 5))?>.png" height="<?=min(32, 20 + $f[$slot] * 2)?>" alt="">
                <?php endif; ?>
              <?php endfor; ?>
            </div>
          <?php endif; ?>
          <?php if ($_my): ?>
            <div class="ui_row_sub">
              <img src="<?=$f['seed']?>" class="price_img" height="14" alt="">
              Семена: <b class="<?=$f['need_parts'] ? 'c_green' : ''?>"><?=(int)$f['parts']?> / 5</b>
            </div>
          <?php else: ?>
            <div class="ui_row_sub">
              Выращено цветков: <b><?=(int)$f['lvl']?></b>
            </div>
          <?php endif; ?>
        </div>
        <?php if ($_my): ?>
          <div class="ui_row_act">
            <?php if ($f['need_parts']): ?>
              <a href="/garden?add=<?=(int)$idx?>" class="bbtn">
                <span class="br"><span class="bc"><img class="price_img" src="/view/image/icons/leika.png" width="16" alt=""> Полить</span></span>
              </a>
            <?php else: ?>
              <span class="shelf_wait" title="Нужно 5 семян">
                <img src="/view/image/icons/leika_gray.png" width="24" height="24" alt="">
                <span>ещё <?=max(1, 5 - (int)$f['parts'])?></span>
              </span>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </div></div></div></div></div>
  </div>
<?php endforeach; ?>

<?php if ($_my): ?>
  <div class="msg mrg_msg1 mt5 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_12">
      Из каждых 5 семян можно вырастить цветок (+2 красоты). Семена добываются на <a href="/glade" class="darkgreen_link">Поляне</a>.
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <?php if ($_my): ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/glade" class="mb_ttl glade"><span>На Поляну за семенами</span></a></div></div></div>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/" class="mb_ttl back"><span>Назад</span></a></div></div></div>
    <?php else: ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/view_profile?pet_id=<?=(int)$user['id']?>" class="mb_ttl back"><span>Назад в профиль</span></a></div></div></div>
    <?php endif; ?>
  </div></div></div></div></div>
</div>
