<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc">Желающие вступить в клуб</div></div></div>

<?php if (!empty($error)): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
      <span class="warning"><?=htmlspecialchars($error)?></span>
    </div></div></div>
  </div>
<?php endif; ?>

<div class="msg mrg_msg1 mt10 c_brown3">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <?php if (empty($requests)): ?>
      <div class="p5 c_gray font_13">Заявок в ваш клуб пока нет.</div>
    <?php else: ?>
      <?php foreach ($requests as $idx => $r): ?>
        <div class="ui_row pt3 pb3">
          <div class="ui_row_body">
            <div class="ui_row_title">
              <a href="/profile?id=<?=(int)$r['user_id']?>" class="orange_dark2"><?=htmlspecialchars($r['name'])?></a>
            </div>
            <div class="ui_row_sub">Уровень: <b><?=(int)$r['level']?></b></div>
          </div>
          <div class="ui_row_act" style="flex-direction: row; gap: 6px;">
            <a href="/reception?id=<?=(int)$club['id']?>&amp;accept=<?=(int)$r['user_id']?>" class="bbtn"><span class="br"><span class="bc">Принять</span></span></a>
            <a href="/reception?id=<?=(int)$club['id']?>&amp;reject=<?=(int)$r['user_id']?>" class="bbtn_red"><span class="br"><span class="bc">Отклонить</span></span></a>
          </div>
        </div>
        <?php if ($idx < count($requests) - 1): ?><div class="hr4"></div><?php endif; ?>
      <?php endforeach; ?>
    <?php endif; ?>
  </div></div></div></div></div>
</div>

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
  <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/online?club=true&amp;club_back=<?=(int)$club['id']?>" class="mb_ttl search">Набор игроков</a></div></div></div>
  <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/club?id=<?=(int)$club['id']?>" class="mb_ttl back">Назад в клуб</a></div></div></div>
</div></div></div></div></div></div>
