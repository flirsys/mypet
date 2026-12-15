<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc"><span class="green_dark">Клуб <?=htmlspecialchars($club['name'])?></span></div></div></div>

	<div class="msg mrg_msg1 mt10 mb10 c_brown4">
		<div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
			<a class="<?=$type === 1 ? 'online_link1' : 'online_link0'?>" href="/club_history?id=<?=$club['id']?>&amp;type=1&amp;page=1">Игроки</a> <img src="/view/img/ico16-separator.png" class="mlr5" width="16" height="16" alt="|">
			<a class="<?=$type === 2 ? 'online_link1' : 'online_link0'?>" href="/club_history?id=<?=$club['id']?>&amp;type=2&amp;page=1">Топики</a>
		</div></div></div></div></div>
	</div>

<div class="msg mrg_msg1 mt5 c_brown4">
	<div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left p10 td_un">
    <?php if (empty($history)): ?>
      <div class="cntr font_14 c_gray">Записей пока нет</div>
    <?php else: ?>
      <?php foreach ($history as $h): ?>
        <div class="mb2">
          <span class="c_gray"><?=date('d.m H:i', (int)$h['created_at'])?></span>
          <?php if (!empty($h['actor_id']) && !empty($h['actor_name'])): ?>
            <a href="/profile?id=<?=$h['actor_id']?>" class="pet_name"><?=htmlspecialchars($h['actor_name'])?></a>
          <?php endif; ?>

          <?php if ($type === 2): ?>
            <span class="succes"> удалил <?php if (!empty($h['target_id'])): ?><a href="/thread?id=<?=$h['target_id']?>"><?=htmlspecialchars($h['text'])?></a><?php else: ?><?=htmlspecialchars($h['text'])?><?php endif; ?></span>
          <?php else: ?>
            <?php if ($h['action'] === 'accept'): ?>
              <span class="succes"> принял </span><a href="/profile?id=<?=$h['target_id']?>" class="pet_name"><?=htmlspecialchars($h['target_name'] ?: 'Игрока')?></a>
            <?php elseif ($h['action'] === 'kick'): ?>
              <span class="warning"> исключил </span><a href="/profile?id=<?=$h['target_id']?>" class="pet_name"><?=htmlspecialchars($h['target_name'] ?: 'Игрока')?></a><span class="warning"> из клуба </span>
            <?php elseif ($h['action'] === 'leave'): ?>
              <span class="warning"> покинул клуб</span>
            <?php elseif ($h['action'] === 'promote'): ?>
              <span class="succes"> <?=htmlspecialchars($h['text'])?></span>
            <?php else: ?>
              <span class="orange_dark2"> <?=htmlspecialchars($h['text'])?></span>
            <?php endif; ?>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

    <?php if ($totalPages > 1): ?>
      <div class="pgn mt7">
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
          <?php if ($p == $page_num): ?>
            <a class="page_link_current cur" href="/club_history?id=<?=$club['id']?>&amp;type=<?=$type?>&amp;page=<?=$p?>"><?=$p?></a>
          <?php else: ?>
            <a class="page_link" href="/club_history?id=<?=$club['id']?>&amp;type=<?=$type?>&amp;page=<?=$p?>"><?=$p?></a>
          <?php endif; ?>
        <?php endfor; ?>
        <?php if ($page_num < $totalPages): ?>
          <a class="page_link" href="/club_history?id=<?=$club['id']?>&amp;type=<?=$type?>&amp;page=<?=$page_num + 1?>">&gt;&gt;</a>
        <?php endif; ?>
      </div>
    <?php endif; ?>
	</div></div></div></div></div>
</div>

	<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
		<div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/club?id=<?=$club['id']?>" class="mb_ttl back">Назад в клуб</a></div></div></div>
	</div></div></div></div></div></div>
