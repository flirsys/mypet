<?php
  $addBackHref = isset($backUrl)
    ? str_replace('&', '&amp;', $backUrl)
    : ($clubId ? ('/forum?club_id=' . (int)$clubId . '&amp;section=' . (int)$forum_id) : ($forum_id > 0 ? '/forum?parent_id=' . (int)$forum_id : '/forum'));
?>
<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc"><?=\core\Security::escape($sectionTitle ?? $page_title)?></div></div></div>

<?php if ($isPreview && !empty($thread_text)): ?>
  <div class="posts">
    <div class="msg mrg_msg1 mt5 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
        <div class="thread_msg">
          <div class="thread_title">
            <img src="<?=\core\Races::getSmallAvatar((int)($core->user['pet'] ?? 1))?>" class="pet_icon mb3" alt="">
            <a href="/profile" class="orange_dark2"><?=\core\Security::escape($core->user['name'])?></a>
            <span class="post_date nowrap">Предпросмотр</span>
          </div>
          <div class="thread_content">
            <?php if (!empty($thread_name)): ?>
              <div class="bold c_brown3 mb3"><?=\core\Security::escape($thread_name)?></div>
            <?php endif; ?>
            <span><?=$core->bbcode($thread_text)?></span>
          </div>
        </div>
      </div></div></div></div></div>
    </div>
  </div>
<?php endif; ?>

<?php if ($core->isBanned()): ?>
  <?=$core->renderBanNotice()?>
<?php elseif (!$canCreate): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr font_14">
      <span class="orange_dark2"><?=$error ? \core\Security::escape($error) : 'Создавать темы на форуме можно начиная с 10 уровня'?></span><br>
      <span class="small c_gray">Ваш текущий уровень: <?=(int)$core->user['level']?></span>
    </div></div></div></div></div>
  </div>
<?php else: ?>
  <?php if ($error): ?>
    <div class="lplate warning mt10">
      <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4 font_14">
        <?=\core\Security::escape($error)?>
      </div></div></div>
    </div>
  <?php endif; ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <form action="/create_thread" method="POST">
        <?=\core\Security::csrfField()?>
        <input type="hidden" name="forum_id" value="<?=(int)$forum_id?>">
        <?php if (!empty($clubId)): ?>
          <input type="hidden" name="club_id" value="<?=(int)$clubId?>">
          <input type="hidden" name="section" value="<?=(int)$forum_id?>">
        <?php endif; ?>
        <?php if ($withPoll): ?><input type="hidden" name="vote" value="1"><?php endif; ?>

        <span class="thread_name">Заголовок</span><br>
        <input type="text" class="send_message" name="thread_name" value="<?=\core\Security::escape($thread_name)?>" maxlength="80" required>

        <span class="thread_name">Содержание</span><br>
        <textarea class="thread_text" name="thread_text" rows="5" placeholder="Текст сообщения..." required><?=\core\Security::escape($thread_text)?></textarea>

        <?php if ($withPoll): ?>
          <span class="thread_name">Варианты опроса</span><br>
          <?php for ($i = 0; $i < 5; $i++): ?>
            <span class="fl mlr5">Вариант <?=$i + 1?></span><br>
            <input type="text" class="send_message" name="vote<?=$i + 1?>" value="<?=\core\Security::escape($poll_options[$i] ?? '')?>" maxlength="80">
          <?php endfor; ?>
          <br>
        <?php endif; ?>

        <div class="form_actions_row">
          <button type="submit" class="bbtn_submit compact">
            <span class="bbtn"><span class="br"><span class="bc plr5"><?=$withPoll ? 'Создать опрос' : 'Создать тему'?></span></span></span>
          </button>
          <button type="submit" name="preview" value="1" class="btn_link_submit c_brown3 font_13">
            Предпросмотр
          </button>
        </div>
      </form>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
  <?php if ($canCreate): ?>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/bbcodes" class="mb_ttl edit"><span>BB-коды</span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/smiles" class="mb_ttl happy"><span>Смайлы</span></a></div></div></div>
  <?php endif; ?>
  <div class="mbtn"><div class="mb_r"><div class="mb_c">
    <a href="<?=$addBackHref?>" class="mb_ttl back"><span>Назад к темам</span></a>
  </div></div></div>
</div></div></div></div></div></div>
