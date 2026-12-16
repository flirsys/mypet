<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc"><?=\core\Security::escape($page_title)?></div></div></div>
<?php if ($core->isBanned()): ?>
  <?=$core->renderBanNotice()?>
<?php endif; ?>

<?php if ($clubId > 0 && $clubSection === 0): ?>
  <!-- CLUB FORUM 3-SECTION ROOT (Общее / Клубное / Для директора) -->
  <div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <?php foreach ($clubSectionsList as $sec):
      $tc = (int)$sec['threads_count'];
      $secUnread = !empty($sec['has_unread']);
    ?>
      <div class="mbtn <?=$secUnread ? 'orange' : 'read_item'?>"><div class="mb_r"><div class="mb_c">
        <a href="/forum?club_id=<?=(int)$clubId?>&amp;section=<?=(int)$sec['id']?>" class="font_14 mb_ttl <?=$secUnread ? 'chat c_brown3 bold' : 'chat_read c_gray'?>">
          <span><?=\core\Security::escape($sec['title'])?></span>
          <span class="mbtn_meta <?=$secUnread ? 'ready' : ''?>"><?=$tc?> <?=\core\Core::numWord($tc, 'тема', 'темы', 'тем')?></span>
        </a>
      </div></div></div>
    <?php endforeach; ?>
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
      <a href="/club?id=<?=(int)$clubId?>" class="mb_ttl back"><span>Назад в клуб</span></a>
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
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 tab_bar compact_tabs">
        <?php $fIdx = 0; foreach ($filters as $k => $label): if ($fIdx++ > 0): ?><img src="/view/img/ico16-separator.png" width="12" height="12" alt=""><?php endif; ?>
          <a class="<?=$filter === $k ? 'online_link1' : 'online_link0'?>" href="<?=$baseFilterUrl?><?=!empty($baseParams) ? '&amp;' : ''?>filter=<?=$k?>"><?=$label?></a>
        <?php endforeach; ?>
      </div></div></div></div></div>
    </div>
  <?php endif; ?>

  <?php if (!empty($searchQuery)): ?>
    <div class="msg mrg_msg1 mt5 c_brown3">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr font_13">
        Поиск «<b><?=\core\Security::escape($searchQuery)?></b>»: найдено <b><?=(int)$totalThreads?></b>
        &nbsp;<a href="<?=$clubId > 0 ? "/forum?club_id={$clubId}&amp;section={$clubSection}" : ($parentId > 0 ? "/forum?parent_id={$parentId}" : "/forum")?>" class="darkgreen_link">Сбросить</a>
      </div></div></div></div></div>
    </div>
  <?php endif; ?>

  <?php if ((!empty($categories) && empty($searchQuery)) || !empty($threads)): ?>
    <div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <?php if (!empty($categories) && empty($searchQuery)): ?>
        <?php foreach ($categories as $cat):
          $cCount = (int)($cat['threads_count'] ?? 0);
          $catUnread = !empty($cat['has_unread']);
        ?>
          <div class="mbtn <?=$catUnread ? 'orange' : 'read_item'?>"><div class="mb_r"><div class="mb_c">
            <a href="/forum?parent_id=<?=(int)$cat['id']?>" class="font_14 mb_ttl <?=$catUnread ? 'chat c_brown3 bold' : 'chat_read c_gray'?>">
              <span><?=\core\Security::escape($cat['title'])?></span>
              <span class="mbtn_meta <?=$catUnread ? 'ready' : ''?>"><?=$cCount?> <?=\core\Core::numWord($cCount, 'тема', 'темы', 'тем')?></span>
            </a>
          </div></div></div>
        <?php endforeach; ?>
      <?php endif; ?>

      <?php if (!empty($threads)): ?>
        <?php foreach ($threads as $t):
          $cleanTitle = html_entity_decode($t['title'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
          $isUnread = !empty($t['is_unread']);
          $isPinned = !empty($t['is_pinned']);
          $isClosed = !empty($t['is_closed']);
          $iconCls = $isUnread ? 'talk_new' : 'talk_read';
          $colorCls = $isUnread ? 'c_brown3 bold' : 'c_gray';
          $pinCls = $isPinned ? 'attached' : '';
        ?>
          <div class="mbtn <?=$isUnread ? 'orange' : 'read_item'?>"><div class="mb_r"><div class="mb_c">
            <a href="/thread?id=<?=(int)$t['id']?>" class="font_14 mb_ttl <?=$iconCls?> <?=$colorCls?> <?=$pinCls?>">
              <span>
                <?php if (!empty($t['has_poll'])): ?><img class="price_img" src="/view/image/icons/vote2.png" alt=""><?php endif; ?>
                <?=\core\Security::escape($cleanTitle)?>
                <?php if ($isClosed): ?><img class="price_img" src="/view/img/icons/forum-locked.png" width="14" height="14" alt="Закрыта" title="Тема закрыта"><?php endif; ?>
              </span>
              <span class="mbtn_meta <?=$isUnread ? 'ready' : ''?>"><img class="price_img" src="/view/image/icons/talk_read.png" alt=""><?=(int)$t['posts_count']?></span>
            </a>
          </div></div></div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div></div></div></div></div></div>
  <?php elseif ($parentId > 0 || ($clubId > 0 && $clubSection > 0) || !empty($searchQuery)): ?>
    <div class="msg mrg_msg1 mt10 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr font_14">
        <?=!empty($searchQuery) ? 'По вашему запросу тем не найдено.' : 'В этом разделе пока нет тем.'?>
      </div></div></div></div></div>
    </div>
  <?php endif; ?>

  <?php if (($parentId > 0 || ($clubId > 0 && $clubSection > 0) || !empty($searchQuery)) && $maxPage > 1): ?>
    <div class="msg mrg_msg1 mt5 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
        <?=\core\Core::renderPagination($page_num, $maxPage, str_replace('&amp;', '&', $baseFilterUrl) . ($filter !== 'all' ? (!empty($baseParams) ? "&filter={$filter}" : "filter={$filter}") : ''))?>
      </div></div></div></div></div>
    </div>
  <?php endif; ?>

  <!-- NATIVE SEARCH BOX -->
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <form method="GET" action="/forum">
        <?php if ($clubId === 0 && $parentId > 0): ?><input type="hidden" name="parent_id" value="<?=(int)$parentId?>"><?php endif; ?>
        <?php if ($clubId > 0): ?>
          <input type="hidden" name="club_id" value="<?=(int)$clubId?>">
          <input type="hidden" name="section" value="<?=(int)$clubSection?>">
        <?php endif; ?>
        <input type="text" class="send_message" name="q" value="<?=\core\Security::escape($searchQuery ?? '')?>" placeholder="Поиск по форуму...">
        <div class="mt5">
          <button type="submit" class="bbtn_submit compact">
            <span class="bbtn"><span class="br"><span class="bc plr5">Найти</span></span></span>
          </button>
        </div>
      </form>
    </div></div></div></div></div>
  </div>

  <!-- ACTIONS & NAVIGATION -->
  <?php if ($parentId > 0 || ($clubId > 0 && $clubSection > 0) || !empty($searchQuery)): ?>
    <?php $targetCatForAdd = ($clubId > 0) ? $clubSection : $parentId; ?>
    <div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <?php if ($canCreateThread): ?>
        <div class="mbtn"><div class="mb_r"><div class="mb_c">
          <a href="/add_thread?forum_id=<?=(int)$targetCatForAdd?>&amp;club_id=<?=(int)$clubId?><?=$clubId > 0 ? '&amp;section=' . (int)$clubSection : ''?>" class="mb_ttl talk_add"><span>Создать тему</span></a>
        </div></div></div>
        <div class="mbtn"><div class="mb_r"><div class="mb_c">
          <a href="/add_thread?forum_id=<?=(int)$targetCatForAdd?>&amp;club_id=<?=(int)$clubId?><?=$clubId > 0 ? '&amp;section=' . (int)$clubSection : ''?>&amp;vote=1" class="mb_ttl vote"><span>Создать опрос</span></a>
        </div></div></div>
      <?php elseif (!$core->isBanned() && !($clubId === 0 && $parentId === 1)): ?>
        <div class="mbtn read_item"><div class="mb_r"><div class="mb_c">
          <span class="mb_ttl talk_add c_gray"><span>Создать тему (с 10 ур.)</span></span>
        </div></div></div>
      <?php endif; ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/forum?read_all=1<?=$clubId > 0 ? '&amp;club_id=' . (int)$clubId . '&amp;section=' . (int)$clubSection : ($parentId > 0 ? '&amp;parent_id=' . (int)$parentId : '')?>" class="mb_ttl forum_check"><span>Отметить все как прочитанные</span></a>
      </div></div></div>
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="<?=$clubId > 0 ? '/forum?club_id=' . (int)$clubId : ($currentCategory && $currentCategory['parent_id'] > 0 ? '/forum?parent_id=' . (int)$currentCategory['parent_id'] : '/forum')?>" class="mb_ttl back">
          <span><?=$clubId > 0 ? 'К разделам форума клуба' : 'Назад к форуму'?></span>
        </a>
      </div></div></div>
    </div></div></div></div></div></div>
  <?php else: ?>
    <div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/" class="mb_ttl back"><span>Назад</span></a>
      </div></div></div>
    </div></div></div></div></div></div>
  <?php endif; ?>

<?php endif; ?>
