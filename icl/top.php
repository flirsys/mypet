<?php
  $topUserPet = (int)($core->user['pet'] ?? 1);
  $topUserLvl = (int)($core->user['level'] ?? 1);
  $canPaylist = $topUserLvl >= \core\Core::getLevelGate('paylist');
  $topUnread = $mess->getUnreadCount((int)$core->user['id']);
  $topExpP = min(100, max(0, (int)($core->user['exp_p'] ?? 0)));
?>
<div class="top_bar_flex">
  <div class="ava_stat_flex">
    <a href="/profile" title="<?=\core\Security::escape($core->user['name'] ?? 'Питомец')?>">
      <img src="/view/img/ava<?=$topUserPet?>_mini.png" alt="Питомец">
    </a>
  </div>

  <div class="hdr_flex">
    <span class="stat_flex" title="Красота: <?=number_format((int)$core->user['beauty'], 0, '', ' ')?>">
      <a href="/gear"><img class="price_img" src="/view/image/icons/beauty.png" alt=""><?=$core->formatNumber((int)$core->user['beauty'])?></a>
    </span>
    <span class="stat_flex" title="Монеты: <?=number_format((int)$core->user['coin'], 0, '', ' ')?>">
      <?php if ($canPaylist): ?>
        <a href="/paylist"><img class="price_img" src="/view/image/icons/coin.png" alt=""><?=$core->formatNumber((int)$core->user['coin'])?></a>
      <?php else: ?>
        <span><img class="price_img" src="/view/image/icons/coin.png" alt=""><?=$core->formatNumber((int)$core->user['coin'])?></span>
      <?php endif; ?>
    </span>
    <span class="stat_flex" title="Сердечки: <?=number_format((int)$core->user['heart'], 0, '', ' ')?>">
      <?php if ($canPaylist): ?>
        <a href="/paylist?type=heart"><img class="price_img" src="/view/image/icons/heart.png" alt=""><?=$core->formatNumber((int)$core->user['heart'])?></a>
      <?php else: ?>
        <span><img class="price_img" src="/view/image/icons/heart.png" alt=""><?=$core->formatNumber((int)$core->user['heart'])?></span>
      <?php endif; ?>
    </span>
  </div>

  <?php if ($topUnread > 0): ?>
    <div class="mail_flex">
      <a class="top_mail_badge" href="/messages" title="Новые сообщения (<?=(int)$topUnread?>)">
        <img src="/view/image/icons/post_new.png" width="20" height="20" alt="Почта">
        <span><?=(int)$topUnread?></span>
      </a>
    </div>
  <?php endif; ?>
</div>

<div class="rplate" title="Уровень <?=$topUserLvl?> | Опыт: <?=number_format((int)$core->user['exp'], 0, '', ' ')?> / <?=number_format((int)$core->user['exp_max'], 0, '', ' ')?>">
  <div class="rp_r">
    <div class="rp_c">
      <div class="wr">
        <div class="level_bar_flex">
          <span class="lvl_num">
            <img src="/view/img/ico16-up.png" height="16" width="16" alt="">
            <?=$topUserLvl?>
          </span>
          <div class="lvl_prg">
            <div class="prg">
              <div class="end">
                <div class="rate" style="width:<?=$topExpP?>%;">
                  <div class="rr"><div class="rl"></div></div>
                </div>
              </div>
            </div>
          </div>
          <span class="lvl_pct"><?=$topExpP?>%</span>
        </div>
      </div>
    </div>
  </div>
</div>
