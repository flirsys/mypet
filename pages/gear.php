<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">Одежда</div>
  </div>
</div>

<?php if (!empty($gearError)): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
      <span class="warning"><?=htmlspecialchars($gearError)?></span>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($gearSuccess)): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
      <span class="succes"><?=htmlspecialchars($gearSuccess)?></span>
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
            <?=($pet_c == 0 ? '<span class="c_gray">Пустой слот</span>' : htmlspecialchars($sets_list[$pet_c][$i]['ru']))?>
            <?php if ($upLvl > 0): ?><span class="c_green"> +<?=$upLvl?></span><?php endif; ?>
          </div>
          <div class="ui_row_sub">
            <?=$type?>
            <?php if ($pet_c != 0): ?>
              &middot; +<img class="price_img" src="/view/image/icons/beauty.png" alt=""><b><?=$slotTotalB?></b>
              <?php if ($upBonus > 0): ?><span class="c_green">(+<?=$upBonus?>)</span><?php endif; ?>
            <?php endif; ?>
          </div>
          <?php if ($_my && $pet_c != 0): ?>
            <div><a class="ui_row_link" href="/gear?remove=<?=$i?>">Снять в шкаф</a></div>
          <?php endif; ?>
        </div>
        <div class="ui_row_act">
          <?php if ($_my && $pet_c != 0): ?>
            <?php if ($upLvl < $upStats['max']): ?>
              <a href="/gear?upgrade=<?=$i?>" class="bbtn">
                <span class="br"><span class="bc">Ап <img class="price_img" src="/view/image/icons/coin.png" alt=""><?=$upStats['coin']?> <img class="price_img" src="/view/image/icons/heart.png" alt=""><?=$core->formatNumber($upStats['heart'])?></span></span>
              </a>
            <?php else: ?>
              <span class="c_green bold font_12">Макс. +<?=$upStats['max']?></span>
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
      Вещи дают <?=htmlspecialchars($user['name'])?> +<img class="price_img" src="/view/image/icons/beauty.png" alt=""><b><?=$beauty?></b> красоты
    <?php endif; ?>
  </div></div></div></div></div>
</div>

<?php if ($_my): ?>
  <div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/chest" class="mb_ttl chest"><span>Шкаф</span><span class="mbtn_meta"><?=$all_chest?> / 20</span></a>
    </div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/sets" class="mb_ttl shop"><span>Магазин комплектов</span></a>
    </div></div></div>
  </div></div></div></div></div></div>
<?php else: ?>
  <div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/profile?id=<?=(int)$user['id']?>" class="mb_ttl back">Назад</a>
    </div></div></div>
  </div></div></div></div></div></div>
<?php endif; ?>
