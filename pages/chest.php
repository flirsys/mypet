<?php
  $chFlashOk = $_SESSION['flash_ok'] ?? null;
  $chFlashErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
?>
<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc">Шкаф (<?=(int)$all_chest?> из 20)</div></div></div>

<?php if (!empty($chFlashErr)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4"><?=\core\Security::escape($chFlashErr)?></div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($chFlashOk)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4"><?=\core\Security::escape($chFlashOk)?></div></div></div>
  </div>
<?php endif; ?>

<?php if ($all_chest > 0 && $totalSellAll > 0 && isset($_GET['sell_all_ask'])): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <div class="mb5">Продать все вещи в шкафу за <img src="/view/image/icons/coin.png" class="price_img" alt=""><b><?=(int)$totalSellAll?></b> <?=\core\Core::numWord((int)$totalSellAll, 'монету', 'монеты', 'монет')?>?</div>
      <div class="confirm_actions">
        <form method="POST" action="/chest" class="inline_form">
          <?=\core\Security::csrfField()?>
          <input type="hidden" name="sell_all" value="1">
          <button type="submit" class="bbtn_submit compact">
            <span class="bbtn"><span class="br"><span class="bc plr5">Да, продать</span></span></span>
          </button>
        </form>
        <a href="/chest" class="bbtn_red"><span class="br"><span class="bc plr5">Отмена</span></span></a>
      </div>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if ($all_chest > 0): ?>
  <?php foreach ($chestItems as $item):
    $i = $chest->getItem($item['type'], $item['item']);
    if ($i === null) continue;
    $pet_item = (int)($g_shop[$item['type']] ?? 0);
    $itemTier = (int)$item['item'];
  ?>
    <div class="msg mrg_msg1 mt5 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
        <div class="ui_row">
          <div class="ui_row_ico">
            <img src="/view/image/item/<?=$i['icon']?>.png" alt="">
          </div>
          <div class="ui_row_body">
            <div class="ui_row_title">
              <span><?=\core\Security::escape($i['name'])?></span>
              <?php if ($pet_item === $itemTier): ?>
                <span class="lvl_badge green">Надето</span>
              <?php elseif ($pet_item > $itemTier): ?>
                <span class="lvl_badge muted">Есть лучше</span>
              <?php endif; ?>
            </div>
            <div class="ui_row_sub">
              +<img class="price_img" src="/view/image/icons/beauty.png" alt=""><b><?=(int)$i['beauty']?></b> красоты
            </div>
          </div>
          <div class="ui_row_act">
            <?php if ($pet_item < $itemTier): ?>
              <form method="POST" action="/chest" class="inline_form">
                <?=\core\Security::csrfField()?>
                <input type="hidden" name="use_id" value="<?=(int)$item['id']?>">
                <button type="submit" class="bbtn_submit compact">
                  <span class="bbtn"><span class="br"><span class="bc">Надеть</span></span></span>
                </button>
              </form>
            <?php elseif ($pet_item === $itemTier): ?>
              <span class="c_green bold font_12">Надето</span>
            <?php endif; ?>
            <form method="POST" action="/chest" class="inline_form">
              <?=\core\Security::csrfField()?>
              <input type="hidden" name="sell_id" value="<?=(int)$item['id']?>">
              <button type="submit" class="btn_link_submit ui_row_link">
                Продать за <img src="/view/image/icons/coin.png" class="price_img" alt=""><?=(int)$i['price']?>
              </button>
            </form>
          </div>
        </div>
      </div></div></div></div></div>
    </div>
  <?php endforeach; ?>
<?php else: ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p5 c_gray font_13">
      В шкафу пусто
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
  <?php if ($all_chest > 0 && $totalSellAll > 0): ?>
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/chest?sell_all_ask=1" class="mb_ttl coins">
        <span>Продать всё</span>
        <span class="mbtn_meta ready">+<img src="/view/image/icons/coin.png" class="price_img" alt=""><?=(int)$totalSellAll?></span>
      </a>
    </div></div></div>
  <?php endif; ?>
  <div class="mbtn"><div class="mb_r"><div class="mb_c">
    <a href="/gear" class="mb_ttl slots"><span>Одежда</span><span class="mbtn_meta"><img class="price_img" src="/view/image/icons/slots.png" alt=""><?=(int)$all_c?> / 6</span></a>
  </div></div></div>
  <div class="mbtn"><div class="mb_r"><div class="mb_c">
    <a href="/profile" class="mb_ttl back"><span>Назад</span></a>
  </div></div></div>
</div></div></div></div></div></div>
