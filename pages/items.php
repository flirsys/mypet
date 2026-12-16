<?php
  $itemsFlashOk = $_SESSION['flash_ok'] ?? null;
  $itemsFlashErr = $_SESSION['items_err'] ?? ($_SESSION['flash_err'] ?? null);
  unset($_SESSION['flash_ok'], $_SESSION['items_err'], $_SESSION['flash_err']);
  $errRaw = !empty($itemsFlashErr) ? $itemsFlashErr : ($error ?? null);
?>
<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc"><?=\core\Security::escape($name)?></div>
  </div>
</div>

<?php if (!empty($errRaw)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?php if (is_numeric($errRaw)): ?>
        Вам не хватает <img src="/view/image/icons/coin.png" class="price_img" alt=""><?=(int)$errRaw?> <?=\core\Core::numWord((int)$errRaw, 'монеты', 'монет', 'монет')?>
      <?php else: ?>
        <?=\core\Security::escape((string)$errRaw)?>
      <?php endif; ?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($itemsFlashOk)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($itemsFlashOk)?>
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
            <div class="ui_row_title"><?=\core\Security::escape($sets_list[$c_id][$i]['ru'])?></div>
            <div class="ui_row_sub">
              <span class="stat_pair">
                <span class="c_gray"><?=$slotType?></span>
                <span class="stat_pair_item">+<img class="price_img" src="/view/image/icons/beauty.png" alt=""><b><?=(int)$sets_list[$c_id]['beauty']?></b></span>
              </span>
            </div>
          </div>
          <div class="ui_row_act">
            <?php if ((int)$core->user['level'] >= (int)$sets_list[$c_id]['level']): ?>
              <?php if ($pet_c < (int)$c_id): ?>
                <form method="POST" action="/items?category=cloth&amp;id=<?=(int)$c_id?>" class="inline_form">
                  <?=\core\Security::csrfField()?>
                  <input type="hidden" name="cat" value="cloth">
                  <input type="hidden" name="set_id" value="<?=(int)$c_id?>">
                  <input type="hidden" name="slot" value="<?=$i?>">
                  <button type="submit" class="bbtn_submit compact">
                    <span class="bbtn"><span class="br"><span class="bc">Купить <img src="/view/image/icons/coin.png" class="price_img" alt=""><?=(int)$sets_list[$c_id]['price']?></span></span></span>
                  </button>
                </form>
              <?php elseif ($pet_c === (int)$c_id): ?>
                <span class="c_green bold font_12">Надето</span>
              <?php else: ?>
                <span class="c_gray font_12">Есть лучше</span>
              <?php endif; ?>
            <?php else: ?>
              <span class="bbtn_disabled">
                <span class="br"><span class="bc"><img class="price_img" src="/view/image/icons/level.png" alt=""><?=(int)$sets_list[$c_id]['level']?></span></span>
              </span>
            <?php endif; ?>
          </div>
        </div>
      </div></div></div></div></div>
    </div>
  <?php endfor; ?>

  <?php $sellPrice = (int)floor($sets_list[$c_id]['price'] * 0.75); ?>
  <div class="msg mrg_msg1 mt5 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_12">
      Любую вещь этого комплекта можно продать за <img src="/view/image/icons/coin.png" class="price_img" alt=""><b><?=$sellPrice?></b> <?=\core\Core::numWord($sellPrice, 'монету', 'монеты', 'монет')?>.
    </div></div></div></div></div>
  </div>

  <div class="marea mt10">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/sets" class="mb_ttl back"><span>Назад к комплектам</span></a></div></div></div>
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
            <div class="ui_row_title"><?=\core\Security::escape($nextItem['ru_name'])?></div>
            <div class="ui_row_sub">
              <span class="stat_pair">
                <span class="stat_pair_item">+<img class="price_img" src="/view/image/icons/beauty.png" alt=""><?=(int)$nextStats['beauty']?></span>
                <span class="stat_pair_item">+<img class="price_img" src="/view/image/icons/expirience.png" alt=""><?=(int)$nextStats['exp']?></span>
                <span class="stat_pair_item">+<img class="price_img" src="/view/image/icons/heart.png" alt=""><?=(int)$nextStats['heart']?></span>
              </span>
            </div>
          </div>
          <div class="ui_row_act">
            <?php if ((int)$core->user['level'] >= (int)$nextStats['level']): ?>
              <form method="POST" action="/items?category=<?=$c_?>" class="inline_form">
                <?=\core\Security::csrfField()?>
                <input type="hidden" name="cat" value="<?=$c_?>">
                <input type="hidden" name="type" value="<?=$c_?>">
                <input type="hidden" name="buy_item" value="<?=(int)$nextId?>">
                <button type="submit" class="bbtn_submit compact">
                  <span class="bbtn"><span class="br"><span class="bc">Купить <img src="/view/image/icons/coin.png" class="price_img" alt=""><?=(int)$nextStats['price']?></span></span></span>
                </button>
              </form>
            <?php else: ?>
              <span class="bbtn_disabled">
                <span class="br"><span class="bc"><img class="price_img" src="/view/image/icons/level.png" alt=""><?=(int)$nextStats['level']?></span></span>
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
          <div class="ui_row_title c_gray">
            <span><?=\core\Security::escape($curItem['ru_name'])?></span>
            <span class="lvl_badge green">Текущее</span>
          </div>
          <div class="ui_row_sub">
            <span class="stat_pair">
              <span class="stat_pair_item">+<img class="price_img" src="/view/image/icons/beauty.png" alt=""><?=(int)$curStats['beauty']?></span>
              <span class="stat_pair_item">+<img class="price_img" src="/view/image/icons/expirience.png" alt=""><?=(int)$curStats['exp']?></span>
              <span class="stat_pair_item">+<img class="price_img" src="/view/image/icons/heart.png" alt=""><?=(int)$curStats['heart']?></span>
            </span>
          </div>
        </div>
        <div class="ui_row_act">
          <span class="c_green bold font_12"><img class="price_img" src="/view/image/icons/ok.png" alt=""> Куплено</span>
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
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/categories" class="mb_ttl back"><span>Назад в Магазин</span></a></div></div></div>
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
          <div class="ui_row_title green_dark">
            <span>Премиум</span>
            <span class="lvl_badge">24 часа</span>
          </div>
          <div class="bonus_list">
            <div class="bonus_item"><img class="price_img" src="/view/image/icons/expirience.png" alt=""><span><b>+80%</b> опыта за действия</span></div>
            <div class="bonus_item"><img class="price_img" src="/view/image/icons/heart.png" alt=""><span><b>+50%</b> сердечек за действия</span></div>
            <div class="bonus_item"><img class="price_img" src="/view/image/icons/coin.png" alt=""><span><b>-15%</b> к цене витаминок</span></div>
          </div>
          <?php if ($isVipActive): ?>
            <div class="font_12 c_green bold">Действует до <?=$core->formatDate($core->user['premium_time'])?></div>
          <?php endif; ?>
        </div>
        <div class="ui_row_act">
          <form method="POST" action="/items?category=effect" class="inline_form">
            <?=\core\Security::csrfField()?>
            <input type="hidden" name="cat" value="effect">
            <input type="hidden" name="buy_premium" value="1">
            <button type="submit" class="bbtn_submit compact">
              <span class="bbtn"><span class="br"><span class="bc"><?=$isVipActive ? 'Продлить' : 'Купить'?> <img src="/view/image/icons/coin.png" class="price_img" alt="">50</span></span></span>
            </button>
          </form>
        </div>
      </div>
    </div></div></div></div></div>
  </div>

  <div class="marea mt10">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/categories" class="mb_ttl back"><span>Назад в Магазин</span></a></div></div></div>
    </div></div></div></div></div>
  </div>
<?php endif; ?>
