<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc"><?=htmlspecialchars($name)?></div>
  </div>
</div>

<?php if (!empty($error)): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
      <span class="warning">
        <?php if (is_numeric($error)): ?>
          Вам не хватает <img src="/view/image/icons/coin.png" class="price_img" alt=""><?=(int)$error?> монет
        <?php else: ?>
          <?=htmlspecialchars((string)$error)?>
        <?php endif; ?>
      </span>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if ($c_ == 'cloth'): ?>
  <?php for ($i = 1; $i <= 6; $i++):
    $pet_c = (int)($g_shop['c' . $i] ?? 0);
    $slotType = in_array($i, [2, 4]) ? 'Одежда' : (in_array($i, [1, 3]) ? 'Аксессуар' : 'Украшение');
  ?>
    <div class="msg mrg_msg1 mt5 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
        <div class="ui_row">
          <div class="ui_row_ico">
            <img src="/view/image/item/<?=$sets_list[$c_id][$i]['name']?>.png" alt="">
          </div>
          <div class="ui_row_body">
            <div class="ui_row_title"><?=htmlspecialchars($sets_list[$c_id][$i]['ru'])?></div>
            <div class="ui_row_sub">
              <?=$slotType?> &middot; +<img class="price_img" src="/view/image/icons/beauty.png" alt=""><b><?=$sets_list[$c_id]['beauty']?></b>
            </div>
          </div>
          <div class="ui_row_act">
            <?php if ((int)$core->user['level'] >= (int)$sets_list[$c_id]['level']): ?>
              <?php if ($pet_c < $c_id): ?>
                <a href="?category=cloth&amp;id=<?=$c_id?>&amp;buy=<?=$i?>" class="bbtn">
                  <span class="br"><span class="bc">Купить <img src="/view/image/icons/coin.png" class="price_img" alt=""><?=$sets_list[$c_id]['price']?></span></span>
                </a>
              <?php else: ?>
                <span class="c_gray font_12">Есть лучше</span>
              <?php endif; ?>
            <?php else: ?>
              <span class="bbtn_disabled">
                <span class="br"><span class="bc">Ур. <?=(int)$sets_list[$c_id]['level']?></span></span>
              </span>
            <?php endif; ?>
          </div>
        </div>
      </div></div></div></div></div>
    </div>
  <?php endfor; ?>

  <div class="msg mrg_msg1 mt5 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_12">
      Любую вещь этого комплекта можно продать за <img src="/view/image/icons/coin.png" class="price_img" alt=""><b><?=floor($sets_list[$c_id]['price'] * 0.75)?></b> монет.
    </div></div></div></div></div>
  </div>

  <div class="marea mt10">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/sets" class="mb_ttl back">Назад к комплектам</a></div></div></div>
    </div></div></div></div></div>
  </div>

<?php elseif ($c_ == 'food' || $c_ == 'play'):
  $isFood = ($c_ == 'food');
  $nextItem = $isFood ? ($food_list[$u_food + 1] ?? null) : ($play_list[$u_play + 1] ?? null);
  $nextStats = $isFood ? ($new_food_s ?? null) : ($new_play_s ?? null);
  $nextId = $isFood ? ($u_food + 1) : ($u_play + 1);
  $curItem = $isFood ? $my_food : $my_play;
  $curStats = $isFood ? $my_food_s : $my_play_s;
?>
  <?php if ($nextItem && $nextStats): ?>
    <div class="msg mrg_msg1 mt10 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
        <div class="ui_row">
          <div class="ui_row_ico">
            <img src="/view/image/item/<?=$nextItem['name']?>.png" alt="">
          </div>
          <div class="ui_row_body">
            <div class="ui_row_title"><?=htmlspecialchars($nextItem['ru_name'])?></div>
            <div class="ui_row_sub">
              +<img class="price_img" src="/view/image/icons/beauty.png" alt=""><?=$nextStats['beauty']?>
              &middot; +<img class="price_img" src="/view/image/icons/expirience.png" alt=""><?=$nextStats['exp']?>
              &middot; +<img class="price_img" src="/view/image/icons/heart.png" alt=""><?=$nextStats['heart']?>
            </div>
          </div>
          <div class="ui_row_act">
            <?php if ((int)$core->user['level'] >= (int)$nextStats['level']): ?>
              <a href="/items?category=<?=$c_?>&amp;buy=<?=$nextId?>" class="bbtn">
                <span class="br"><span class="bc">Купить <img src="/view/image/icons/coin.png" class="price_img" alt=""><?=$nextStats['price']?></span></span>
              </a>
            <?php else: ?>
              <span class="bbtn_disabled">
                <span class="br"><span class="bc">Ур. <?=(int)$nextStats['level']?></span></span>
              </span>
            <?php endif; ?>
          </div>
        </div>
      </div></div></div></div></div>
    </div>
  <?php endif; ?>

  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="ui_row">
        <div class="ui_row_ico">
          <img src="/view/image/item/<?=$curItem['name']?>.png" alt="">
        </div>
        <div class="ui_row_body">
          <div class="ui_row_title c_gray"><?=htmlspecialchars($curItem['ru_name'])?> <span class="font_12">(текущая)</span></div>
          <div class="ui_row_sub">
            +<img class="price_img" src="/view/image/icons/beauty.png" alt=""><?=$curStats['beauty']?>
            &middot; +<img class="price_img" src="/view/image/icons/expirience.png" alt=""><?=$curStats['exp']?>
            &middot; +<img class="price_img" src="/view/image/icons/heart.png" alt=""><?=$curStats['heart']?>
          </div>
        </div>
        <div class="ui_row_act">
          <span class="c_green bold font_12"><img class="price_img" src="/view/image/icons/ok.png" alt=""> Активна</span>
        </div>
      </div>
    </div></div></div></div></div>
  </div>

  <div class="msg mrg_msg1 mt5 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_12">
      <?=$isFood ? 'Еда увеличивает' : 'Игры увеличивают'?> сердечки и опыт за действия, а также навсегда повышают красоту питомца.
    </div></div></div></div></div>
  </div>

  <div class="marea mt10">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/categories" class="mb_ttl back">Назад в Магазин</a></div></div></div>
    </div></div></div></div></div>
  </div>

<?php elseif ($c_ == 'effect'):
  $isVipActive = ((int)$core->user['premium_time'] > time());
?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="ui_row">
        <div class="ui_row_ico">
          <img src="/view/image/item/vip1.png" alt="">
        </div>
        <div class="ui_row_body">
          <div class="ui_row_title green_dark">Премиум-аккаунт (24 часа)</div>
          <div class="ui_row_sub">
            +<img class="price_img" src="/view/image/icons/expirience.png" alt=""><b>80%</b> опыта &middot;
            +<img class="price_img" src="/view/image/icons/heart.png" alt=""><b>50%</b> сердечек &middot;
            -<img class="price_img" src="/view/image/icons/coin.png" alt=""><b>15%</b> витаминки
          </div>
          <?php if ($isVipActive): ?>
            <div class="font_12 c_green bold">Действует до <?=$core->formatDate($core->user['premium_time'])?></div>
          <?php endif; ?>
        </div>
        <div class="ui_row_act">
          <a href="/items?category=effect&amp;buy=1" class="bbtn">
            <span class="br"><span class="bc"><?=$isVipActive ? 'Продлить' : 'Купить'?> <img src="/view/image/icons/coin.png" class="price_img" alt="">50</span></span>
          </a>
        </div>
      </div>
    </div></div></div></div></div>
  </div>

  <div class="marea mt10">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/categories" class="mb_ttl back">Назад в Магазин</a></div></div></div>
    </div></div></div></div></div>
  </div>
<?php endif; ?>
