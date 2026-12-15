<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc"><?=htmlspecialchars($houseTitle)?></div>
  </div>
</div>

<!-- STARS RATING -->
<div class="msg mrg_msg1 mt10 c_brown3">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4" style="padding-bottom: 3px;">
    <span class="nowrap">
      <?php
        for ($i = 1; $i <= 5; $i++) {
          $s = 1;
          if ($rating >= $i) $s = 3;
          elseif ($rating > $i - 1 && $rating < $i) $s = 2;
      ?>
        <img class="price_img" src="/view/image/icons/star<?=$s?>.png" alt="">
      <?php } ?>
    </span>
  </div></div></div></div></div>
</div>

<!-- HOUSE VISUAL GRID (1-to-1 mpets.mobi) -->
<?php $listHrefBase = $_my ? '/house_list' : ('/house_list?id=' . (int)$user['id']); ?>
<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <table class="home_profile">
      <tbody>
        <tr>
          <td><a class="item" href="<?=$listHrefBase?>"><img class="item_icon" src="/view/image/item/home1<?=$rooms[1]['icon']?>.png" alt=""></a></td>
          <td><a class="item" href="<?=$listHrefBase?>"><img class="item_icon" src="/view/image/item/home2<?=$rooms[2]['icon']?>.png" alt=""></a></td>
          <td><a class="item" href="<?=$listHrefBase?>"><img class="item_icon" src="/view/image/item/home3<?=$rooms[3]['icon']?>.png" alt=""></a></td>
          <td><a class="item" href="<?=$listHrefBase?>"><img class="item_icon" src="/view/image/item/home4<?=$rooms[4]['icon']?>.png" alt=""></a></td>
        </tr>
        <tr>
          <td><a class="item" href="<?=$listHrefBase?>"><img class="item_icon" src="/view/image/item/home5<?=$rooms[5]['icon']?>.png" alt=""></a></td>
          <td rowspan="2" colspan="2">
            <a href="<?=$listHrefBase?>"><img src="/view/image/myhome<?=min(5, (int)floor($rating))?>.png" alt=""></a>
          </td>
          <td><a class="item" href="<?=$listHrefBase?>"><img class="item_icon" src="/view/image/item/home6<?=$rooms[6]['icon']?>.png" alt=""></a></td>
        </tr>
        <tr>
          <td><a class="item" href="<?=$listHrefBase?>"><img class="item_icon" src="/view/image/item/home7<?=$rooms[7]['icon']?>.png" alt=""></a></td>
          <td><a class="item" href="<?=$listHrefBase?>"><img class="item_icon" src="/view/image/item/home8<?=$rooms[8]['icon']?>.png" alt=""></a></td>
        </tr>
        <tr>
          <td><a class="item" href="<?=$listHrefBase?>"><img class="item_icon" src="/view/image/item/home9<?=$rooms[9]['icon']?>.png" alt=""></a></td>
          <td><a class="item" href="<?=$listHrefBase?>"><img class="item_icon" src="/view/image/item/home10<?=$rooms[10]['icon']?>.png" alt=""></a></td>
          <td><a class="item" href="<?=$listHrefBase?>"><img class="item_icon" src="/view/image/item/home11<?=$rooms[11]['icon']?>.png" alt=""></a></td>
          <td><a class="item" href="<?=$listHrefBase?>"><img class="item_icon" src="/view/image/item/home12<?=$rooms[12]['icon']?>.png" alt=""></a></td>
        </tr>
      </tbody>
    </table>
  </div></div></div></div></div>
</div>

<!-- STATS OVERVIEW -->
<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left">
    <ul class="ml15 ml2_price_img">
      <li>Бонус домика: +<img src="/view/image/icons/expirience.png" class="price_img" alt=""><?=floor($rating) * 5?>% к опыту</li>
      <li>Бонус предметов: +<img src="/view/image/icons/beauty.png" class="price_img" alt=""><?=$all_level * 10?> красоты</li>
    </ul>
  </div></div></div></div></div>
</div>

<!-- CLEAN NATIVE NAVIGATION (1-to-1 mpets.mobi) -->
<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="<?=$listHrefBase?>" class="mb_ttl myhome">Предметы в домике</a>
    </div></div></div>
    <?php if ($_my): ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/categories" class="mb_ttl shop">Магазин</a>
      </div></div></div>
    <?php else: ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/profile?id=<?=(int)$user['id']?>" class="mb_ttl back">Назад</a>
      </div></div></div>
    <?php endif; ?>
  </div></div></div></div></div>
</div>
