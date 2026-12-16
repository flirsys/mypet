<?php
  $gearFlashOk = $_SESSION['flash_ok'] ?? null;
  $gearFlashErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
  $errMsg = !empty($gearError) ? $gearError : $gearFlashErr;
  $okMsg = !empty($gearSuccess) ? $gearSuccess : $gearFlashOk;
?>
<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">Одежда</div>
  </div>
</div>

<?php if (!empty($errMsg)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($errMsg)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($okMsg)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($okMsg)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php
  $beauty = 0;
  for ($i = 1; $i <= 6; $i++) {
    $pet_c = (int)($g_shop['c' . $i] ?? 0);
    $upLvl = (int)($g_shop['c' . $i . '_up'] ?? 0);
    $type = in_array($i, [2, 4]) ? 'Одежда' : (in_array($i, [1, 3]) ? 'Аксессуар' : 'Украшение');
    $baseB = $pet_c !== 0 ? (int)($sets_list[$pet_c]['beauty'] ?? 0) : 0;
    $upBonus = ($pet_c !== 0 && $upLvl > 0) ? ((int)round($baseB * ($upLvl * 0.08)) + ($upLvl * 5)) : 0;
    $slotTotalB = $baseB + $upBonus;
    $beauty += $slotTotalB;
    $upStats = \core\Core::getGearUpgradeStats($upLvl);
?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="ui_row">
        <div class="ui_row_ico">
          <img src="/view/image/item/<?=($pet_c == 0 ? 'empty' : $sets_list[$pet_c][$i]['name'])?>.png" alt="">
        </div>
        <div class="ui_row_body">
          <div class="ui_row_title">
            <span><?=($pet_c == 0 ? '<span class="c_gray">Пустой слот</span>' : \core\Security::escape($sets_list[$pet_c][$i]['ru']))?></span>
            <?php if ($upLvl > 0): ?><span class="lvl_badge green">+<?=$upLvl?></span><?php endif; ?>
          </div>
          <div class="ui_row_sub">
            <span class="stat_pair">
              <span class="c_gray"><?=$type?></span>
              <?php if ($pet_c != 0): ?>
                <span class="stat_pair_item">+<img class="price_img" src="/view/image/icons/beauty.png" alt=""><b><?=$slotTotalB?></b></span>
              <?php endif; ?>
            </span>
            <?php if ($pet_c != 0 && $upBonus > 0): ?>
              <div class="font_11 c_green">Заточка: +<?=$upBonus?> к красоте</div>
            <?php endif; ?>
          </div>
          <?php if ($_my && $pet_c != 0): ?>
            <div>
              <form method="POST" action="/gear" class="inline_form">
                <?=\core\Security::csrfField()?>
                <input type="hidden" name="remove_slot" value="<?=$i?>">
                <button type="submit" class="btn_link_submit ui_row_link">Снять в шкаф</button>
              </form>
            </div>
          <?php endif; ?>
        </div>
        <div class="ui_row_act">
          <?php if ($_my && $pet_c != 0): ?>
            <?php if ($upLvl < $upStats['max']): ?>
              <form method="POST" action="/gear" class="inline_form">
                <?=\core\Security::csrfField()?>
                <input type="hidden" name="upgrade_slot" value="<?=$i?>">
                <button type="submit" class="bbtn_submit compact">
                  <span class="bbtn"><span class="br"><span class="bc">Улучшить</span></span></span>
                </button>
              </form>
              <div class="gear_price_sub">
                <span class="stat_pair_item"><img class="price_img" src="/view/image/icons/coin.png" alt=""><?=(int)$upStats['coin']?></span>
                <span class="stat_pair_item"><img class="price_img" src="/view/image/icons/heart.png" alt=""><?=$core->formatNumber($upStats['heart'])?></span>
              </div>
            <?php else: ?>
              <span class="lvl_badge green">Макс. +<?=(int)$upStats['max']?></span>
            <?php endif; ?>
          <?php elseif ($_my): ?>
            <a href="/sets" class="bbtn"><span class="br"><span class="bc">Купить</span></span></a>
          <?php endif; ?>
        </div>
      </div>
    </div></div></div></div></div>
  </div>
<?php } ?>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_13">
    <?php if ($_my): ?>
      Вещи дают +<img class="price_img" src="/view/image/icons/beauty.png" alt=""><b><?=$beauty?></b> красоты.
      <span class="c_gray">Заточка (+1..+50) сохраняется при смене комплекта!</span>
    <?php else: ?>
      Вещи дают <?=\core\Security::escape($user['name'])?> +<img class="price_img" src="/view/image/icons/beauty.png" alt=""><b><?=$beauty?></b> красоты
    <?php endif; ?>
  </div></div></div></div></div>
</div>

<?php if ($_my): ?>
  <div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/chest" class="mb_ttl chest"><span>Шкаф</span><span class="mbtn_meta"><img class="price_img" src="/view/image/icons/chest.png" alt=""><?=(int)$all_chest?> / 20</span></a>
    </div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/sets" class="mb_ttl shop"><span>Магазин комплектов</span></a>
    </div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/profile" class="mb_ttl back"><span>Назад</span></a>
    </div></div></div>
  </div></div></div></div></div></div>
<?php else: ?>
  <div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/view_profile?pet_id=<?=(int)$user['id']?>" class="mb_ttl back"><span>Назад</span></a>
    </div></div></div>
  </div></div></div></div></div></div>
<?php endif; ?>
