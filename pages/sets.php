<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">Наборы одежды</div>
  </div>
</div>

<?php for ($i = (($page_num - 1) * 3) + 1; $i <= $page_num * 3; $i++):
  if (!isset($sets_list[$i])) continue;
  $locked = ((int)$core->user['level'] < (int)$sets_list[$i]['level']);
?>
  <div class="msg mrg_msg1 mt5 c_brown">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="ui_row_meta_line plr5 mb3">
        <a class="c_orange4 bold font_15" href="/items?category=cloth&amp;id=<?=$i?>">
          <?=htmlspecialchars($sets_list[$i]['name'])?>
        </a>
        <span class="stat_pair font_12 c_brown3">
          <span class="stat_pair_item">+<img src="/view/image/icons/beauty.png" class="price_img" alt=""><b><?=$sets_list[$i]['beauty']?></b>/вещь</span>
          <span class="stat_pair_item"><img src="/view/image/icons/coin.png" class="price_img" alt=""><b><?=$sets_list[$i]['price']?></b></span>
        </span>
      </div>
      <?php if ($locked): ?>
        <div class="cntr font_12 c_gray mb3">Требуется <b><?=(int)$sets_list[$i]['level']?></b> уровень</div>
      <?php endif; ?>
      <div class="set_icons_grid">
        <?php for ($s = 1; $s <= 6; $s++): ?>
          <a href="/items?category=cloth&amp;id=<?=$i?>">
            <img src="/view/image/item/<?=$sets_list[$i][$s]['name']?>.png" alt="">
          </a>
        <?php endfor; ?>
      </div>
    </div></div></div></div></div>
  </div>
<?php endfor; ?>

<div class="msg mrg_msg1 mt10 c_brown">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <?=$core::renderPagination($page_num, 6)?>
  </div></div></div></div></div>
</div>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/categories" class="mb_ttl back">Назад в Магазин</a>
    </div></div></div>
  </div></div></div></div></div>
</div>
