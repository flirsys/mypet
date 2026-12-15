<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc">Шкаф (<?=$all_chest?> из 20)</div></div></div>

<?php if ($all_chest > 0 && $totalSellAll > 0 && isset($_GET['sell_all_ask'])): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
      <div class="mb5">Продать все вещи в шкафу за <img src="/view/image/icons/coin.png" class="price_img" alt=""><b><?=$totalSellAll?></b> монет?</div>
      <a href="/chest?sell_all=1" class="bbtn"><span class="br"><span class="bc">Да, продать</span></span></a>
      <a href="/chest" class="bbtn_red ml5"><span class="br"><span class="bc">Отмена</span></span></a>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if ($all_chest > 0): ?>
  <?php foreach ($chestItems as $item):
    $i = $chest->getItem($item['type'], $item['item']);
    if ($i === null) continue;
    $pet_item = (int)($g_shop[$item['type']] ?? 0);
  ?>
    <div class="msg mrg_msg1 mt5 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
        <div class="ui_row">
          <div class="ui_row_ico">
            <img src="/view/image/item/<?=$i['icon']?>.png" alt="">
          </div>
          <div class="ui_row_body">
            <div class="ui_row_title"><?=htmlspecialchars($i['name'])?></div>
            <div class="ui_row_sub">
              +<img class="price_img" src="/view/image/icons/beauty.png" alt=""><b><?=$i['beauty']?></b> красоты
              <?php if ($pet_item > (int)$item['item']): ?>
                &middot; <span class="c_gray">текущая лучше</span>
              <?php endif; ?>
            </div>
          </div>
          <div class="ui_row_act">
            <?php if ($pet_item <= (int)$item['item']): ?>
              <a href="/chest?use=<?=(int)$item['id']?>" class="bbtn"><span class="br"><span class="bc">Надеть</span></span></a>
            <?php endif; ?>
            <a class="ui_row_link" href="/chest?sell=<?=(int)$item['id']?>">Продать за <img src="/view/image/icons/coin.png" class="price_img" alt=""><?=$i['price']?></a>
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
        <span class="mbtn_meta ready">+<img src="/view/image/icons/coin.png" class="price_img" alt=""><?=$totalSellAll?></span>
      </a>
    </div></div></div>
  <?php endif; ?>
  <div class="mbtn"><div class="mb_r"><div class="mb_c">
    <a href="/gear" class="mb_ttl slots"><span>Одежда</span><span class="mbtn_meta"><?=$all_c?> / 6</span></a>
  </div></div></div>
</div></div></div></div></div></div>
