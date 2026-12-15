<?php $clubId = (int)$club['id']; ?>
<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc"><span class="green_dark">Клуб <?=\core\Security::escape($club['name'])?></span></div></div></div>

<div class="msg mrg_msg1 mt10 mb10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="tab_bar">
      <a class="<?=$type === 1 ? 'online_link1' : 'online_link0'?>" href="/club_history?id=<?=$clubId?>&amp;type=1&amp;page=1">Игроки</a>
      <img src="/view/img/ico16-separator.png" width="16" height="16" alt="|">
      <a class="<?=$type === 2 ? 'online_link1' : 'online_link0'?>" href="/club_history?id=<?=$clubId?>&amp;type=2&amp;page=1">Темы</a>
    </div>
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
            <a href="/view_profile?pet_id=<?=(int)$h['actor_id']?>" class="pet_name"><?=\core\Security::escape($h['actor_name'])?></a>
          <?php endif; ?>

          <?php if ($type === 2): ?>
            <span class="orange_dark2"> <?=\core\Security::escape($h['text'])?></span>
          <?php else: ?>
            <?php if ($h['action'] === 'accept'): ?>
              <span class="succes"> принял </span><a href="/view_profile?pet_id=<?=(int)$h['target_id']?>" class="pet_name"><?=\core\Security::escape($h['target_name'] ?: 'Игрока')?></a>
            <?php elseif ($h['action'] === 'kick'): ?>
              <span class="warning"> исключил </span><a href="/view_profile?pet_id=<?=(int)$h['target_id']?>" class="pet_name"><?=\core\Security::escape($h['target_name'] ?: 'Игрока')?></a><span class="warning"> из клуба</span>
            <?php elseif ($h['action'] === 'leave'): ?>
              <span class="warning"> покинул клуб</span>
            <?php elseif ($h['action'] === 'promote'): ?>
              <span class="succes"> <?=\core\Security::escape($h['text'])?></span>
            <?php else: ?>
              <span class="orange_dark2"> <?=\core\Security::escape($h['text'])?></span>
            <?php endif; ?>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

    <?php if ($totalPages > 1): ?>
      <div class="mt7">
        <?=\core\Core::renderPagination($page_num, $totalPages, '/club_history?id=' . $clubId . '&type=' . (int)$type)?>
      </div>
    <?php endif; ?>
  </div></div></div></div></div>
</div>

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
  <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/club?id=<?=$clubId?>" class="mb_ttl back"><span>Назад в клуб</span></a></div></div></div>
</div></div></div></div></div></div>
