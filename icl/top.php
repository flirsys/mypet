<div class="top_bar_flex">
  <div class="ava_stat_flex">
    <a href="/profile" title="<?=htmlspecialchars($core->user['name'] ?? 'Питомец')?>">
      <img src="/view/img/ava<?=$core->user['pet']?>_mini.png" alt="pet">
    </a>
  </div>

  <div class="hdr_flex">
    <span class="stat_flex" title="Красота: <?=number_format((int)$core->user['beauty'], 0, '', ' ')?>">
      <a href="/gear"><img class="price_img" src="/view/image/icons/beauty.png" alt=""><?=$core->formatNumber((int)$core->user['beauty'])?></a>
    </span>
    <span class="stat_flex" title="Монеты: <?=number_format((int)$core->user['coin'], 0, '', ' ')?>">
      <a href="/paylist"><img class="price_img" src="/view/image/icons/coin.png" alt=""><?=$core->formatNumber((int)$core->user['coin'])?></a>
    </span>
    <span class="stat_flex" title="Сердечки: <?=number_format((int)$core->user['heart'], 0, '', ' ')?>">
      <a href="/paylist?type=heart"><img class="price_img" src="/view/image/icons/heart.png" alt=""><?=$core->formatNumber((int)$core->user['heart'])?></a>
    </span>
  </div>

  <?php if ($mess->getUnreadCount($core->user['id']) > 0): ?>
    <div class="mail_flex">
      <a class="post_btn_top" href="/messages" title="Непрочитанные сообщения"></a>
    </div>
  <?php endif; ?>
</div>

<div class="rplate" title="Уровень <?=(int)$core->user['level']?> | Опыт: <?=number_format((int)$core->user['exp'], 0, '', ' ')?> / <?=number_format((int)$core->user['exp_max'], 0, '', ' ')?>">
  <div class="rp_r">
    <div class="rp_c">
      <div class="wr">
        <div class="level_bar_flex">
          <span class="lvl_num">
            <img src="/view/img/ico16-up.png" height="16" width="16" alt="">
            <?=(int)$core->user['level']?>
          </span>
          <div class="lvl_prg">
            <div class="prg">
              <div class="end">
                <div class="rate" style="width:<?=(int)$core->user['exp_p']?>%;">
                  <div class="rr"><div class="rl"></div></div>
                </div>
              </div>
            </div>
          </div>
          <span class="lvl_pct"><?=(int)$core->user['exp_p']?>%</span>
        </div>
      </div>
    </div>
  </div>
</div>
