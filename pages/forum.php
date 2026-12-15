<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc"><?=htmlspecialchars($page_title)?></div></div></div>

<?php if ($clubId > 0 && $clubSection === 0): ?>
  <!-- CLUB FORUM 3-SECTION ROOT (Общее / Клубное / Для директора) -->
  <div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="forums">
      <?php foreach ($clubSectionsList as $sec): ?>
        <div class="mbtn orange"><div class="mb_r"><div class="mb_c">
          <a href="/forum?club_id=<?=$clubId?>&amp;section=<?=(int)$sec['id']?>" class="font_14 c_brown3 mb_ttl chat">
            <span><?=htmlspecialchars($sec['title'])?></span>
            <span class="mbtn_meta"><?=(int)$sec['threads_count']?> тем</span>
          </a>
        </div></div></div>
      <?php endforeach; ?>
    </div>
  </div></div></div></div></div></div>

  <?php if (!$isClubMember): ?>
    <div class="msg mrg_msg1 mt5 c_brown3">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_12">
        Гостям доступен общий раздел форума. Разделы «Клубное» и «Для директора» открываются участникам клуба.
      </div></div></div></div></div>
    </div>
  <?php endif; ?>

  <div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/club?id=<?=$clubId?>" class="mb_ttl back">Назад в клуб</a>
    </div></div></div>
  </div></div></div></div></div></div>

<?php else: ?>

  <?php if ($parentId > 0 || ($clubId > 0 && $clubSection > 0) || !empty($searchQuery)): ?>
    <?php
      $baseParams = [];
      if ($clubId > 0) {
        $baseParams[] = "club_id={$clubId}";
        if ($clubSection > 0) $baseParams[] = "section={$clubSection}";
      }
      if ($clubId === 0 && $parentId > 0) $baseParams[] = "parent_id={$parentId}";
      if (!empty($searchQuery)) $baseParams[] = "q=" . urlencode($searchQuery);
      $baseFilterUrl = "/forum" . (!empty($baseParams) ? '?' . implode('&amp;', $baseParams) : '?');

      $filters = [
        'all'     => 'Все',
        'unread'  => 'Новые',
        'pinned'  => 'Закреп.',
        'my'      => 'Мои',
        'popular' => 'Популярные',
      ];
    ?>
    <div class="msg mrg_msg1 mt10 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 tab_bar font_13">
        <?php $fIdx = 0; foreach ($filters as $k => $label): if ($fIdx++ > 0): ?><span class="tab_sep">|</span><?php endif; ?>
          <a class="<?=$filter === $k ? 'online_link1' : 'online_link0'?>" href="<?=$baseFilterUrl?><?=!empty($baseParams) ? '&amp;' : ''?>filter=<?=$k?>"><?=$label?></a>
        <?php endforeach; ?>
      </div></div></div></div></div>
    </div>
  <?php endif; ?>

  <?php if (!empty($searchQuery)): ?>
    <div class="msg mrg_msg1 mt5 c_brown3">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr font_13">
        Поиск «<b><?=htmlspecialchars($searchQuery)?></b>»: найдено <b><?=$totalThreads?></b>
        &nbsp;<a href="<?=$clubId > 0 ? "/forum?club_id={$clubId}&amp;section={$clubSection}" : ($parentId > 0 ? "/forum?parent_id={$parentId}" : "/forum")?>" class="c_gray">[сбросить]</a>
      </div></div></div></div></div>
    </div>
  <?php endif; ?>

  <?php if ((!empty($categories) && empty($searchQuery)) || !empty($threads)): ?>
    <div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <?php if (!empty($categories) && empty($searchQuery)): ?>
        <div class="forums">
          <?php foreach ($categories as $cat): ?>
            <div class="mbtn orange"><div class="mb_r"><div class="mb_c">
              <a href="/forum?parent_id=<?=(int)$cat['id']?>" class="font_14 c_brown3 mb_ttl chat">
                <span><?=htmlspecialchars($cat['title'])?></span>
                <?php if (!empty($cat['threads_count'])): ?>
                  <span class="mbtn_meta"><?=(int)$cat['threads_count']?></span>
                <?php endif; ?>
              </a>
            </div></div></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($threads)): ?>
        <div class="forums">
          <?php foreach ($threads as $t):
            $cleanTitle = html_entity_decode($t['title'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $isUnread = !empty($t['is_unread']);
            $isPinned = !empty($t['is_pinned']);
            $isClosed = !empty($t['is_closed']);
            $iconCls = $isUnread ? 'talk_new' : 'talk';
            $colorCls = ($isUnread || $isPinned) ? 'c_brown3' : 'c_gray';
            $pinCls = $isPinned ? 'attached' : '';
          ?>
            <div class="mbtn orange"><div class="mb_r"><div class="mb_c">
              <a href="/thread?id=<?=(int)$t['id']?>" class="font_14 mb_ttl <?=$iconCls?> <?=$colorCls?> <?=$pinCls?>">
                <span>
                  <?php if (!empty($t['has_poll'])): ?><img class="price_img" src="/view/image/icons/vote2.png" alt=""><?php endif; ?>
                  <?=htmlspecialchars($cleanTitle)?>
                  <?php if ($isClosed): ?><span class="small c_gray">[закрыта]</span><?php endif; ?>
                </span>
                <span class="mbtn_meta"><?=(int)$t['posts_count']?></span>
              </a>
            </div></div></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div></div></div></div></div></div>
  <?php elseif ($parentId > 0 || ($clubId > 0 && $clubSection > 0) || !empty($searchQuery)): ?>
    <div class="msg mrg_msg1 mt10 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr font_14">
        <?=!empty($searchQuery) ? 'По вашему запросу тем не найдено.' : 'В этом разделе пока нет топиков.'?>
      </div></div></div></div></div>
    </div>
  <?php endif; ?>

  <?php if (($parentId > 0 || ($clubId > 0 && $clubSection > 0) || !empty($searchQuery)) && $maxPage > 1): ?>
    <div class="msg mrg_msg1 mt5 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
        <?= \core\Core::renderPagination($page_num, $maxPage, str_replace('&amp;', '&', $baseFilterUrl) . ($filter !== 'all' ? (!empty($baseParams) ? "&filter={$filter}" : "filter={$filter}") : '')) ?>
      </div></div></div></div></div>
    </div>
  <?php endif; ?>

  <!-- NATIVE SEARCH BOX -->
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <form method="GET" action="/forum">
        <?php if ($clubId === 0 && $parentId > 0): ?><input type="hidden" name="parent_id" value="<?=$parentId?>"><?php endif; ?>
        <?php if ($clubId > 0): ?>
          <input type="hidden" name="club_id" value="<?=$clubId?>">
          <input type="hidden" name="section" value="<?=$clubSection?>">
        <?php endif; ?>
        <input type="text" class="send_message" name="q" value="<?=htmlspecialchars($searchQuery ?? '')?>" placeholder="Поиск по форуму...">
        <div class="bbtn_sm"><div class="br"><input type="submit" value="Найти"></div></div>
      </form>
    </div></div></div></div></div>
  </div>

  <!-- ACTIONS & NAVIGATION -->
  <?php if ($parentId > 0 || ($clubId > 0 && $clubSection > 0) || !empty($searchQuery)): ?>
    <?php $targetCatForAdd = ($clubId > 0) ? $clubSection : $parentId; ?>
    <div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <?php if ($canCreateThread): ?>
        <div class="mbtn"><div class="mb_r"><div class="mb_c">
          <a href="/add_thread?forum_id=<?=$targetCatForAdd?>&amp;club_id=<?=$clubId?><?=$clubId > 0 ? '&amp;section=' . $clubSection : ''?>" class="mb_ttl talk_add">Создать топик</a>
        </div></div></div>
        <div class="mbtn"><div class="mb_r"><div class="mb_c">
          <a href="/add_thread?forum_id=<?=$targetCatForAdd?>&amp;club_id=<?=$clubId?><?=$clubId > 0 ? '&amp;section=' . $clubSection : ''?>&amp;vote=1" class="mb_ttl vote">Создать опрос</a>
        </div></div></div>
      <?php else: ?>
        <div class="mbtn"><div class="mb_r"><div class="mb_c">
          <a href="/add_thread?forum_id=<?=$targetCatForAdd?>&amp;club_id=<?=$clubId?><?=$clubId > 0 ? '&amp;section=' . $clubSection : ''?>" class="mb_ttl talk_add c_gray">Создать топик (с 10 ур.)</a>
        </div></div></div>
      <?php endif; ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/forum?read_all=1<?=$clubId > 0 ? '&amp;club_id=' . $clubId . '&amp;section=' . $clubSection : ($parentId > 0 ? '&amp;parent_id=' . $parentId : '')?>" class="mb_ttl forum_check">Отметить все как прочитанные</a>
      </div></div></div>
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="<?=$clubId > 0 ? '/forum?club_id=' . $clubId : ($currentCategory && $currentCategory['parent_id'] > 0 ? '/forum?parent_id=' . $currentCategory['parent_id'] : '/forum')?>" class="mb_ttl back">
          <?=$clubId > 0 ? 'К разделам форума клуба' : 'Назад к форумам'?>
        </a>
      </div></div></div>
    </div></div></div></div></div></div>
  <?php endif; ?>

<?php endif; ?>
