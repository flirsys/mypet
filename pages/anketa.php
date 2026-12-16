<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">Анкета <?=!$_my ? htmlspecialchars($user['name']) : ''?></div>
  </div>
</div>

<?php if (!empty($anketaSuccess)): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
      <span class="succes"><?=htmlspecialchars($anketaSuccess)?></span>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($anketaError)): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
      <span class="warning"><?=htmlspecialchars($anketaError)?></span>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if ($_my && $core->isBanned()): ?>
  <?=$core->renderBanNotice()?>
<?php elseif ($_my): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left p10 font_13">
      <form action="/anketa" method="POST">
        <?=\core\Security::csrfField()?>

        <div class="mb10">
          <div class="orange_dark2 bold mb3"><img src="/view/image/icons/about.png" alt="" class="price_img"> О себе</div>
          <input type="text" name="about" value="<?=htmlspecialchars($bio_me)?>" maxlength="42" class="anketa_input">
          <div class="c_orange3 font_12 mt2">Отображается в профиле питомца (до 42 символов)</div>
        </div>

        <div class="mb10">
          <div class="orange_dark2 bold mb3"><img src="/view/image/icons/name.png" alt="" class="price_img"> Реальное имя</div>
          <input type="text" name="real_name" value="<?=htmlspecialchars($bio_name)?>" maxlength="100" class="anketa_input">
        </div>

        <div class="mb10">
          <div class="orange_dark2 bold mb3"><img src="/view/image/icons/anketa_gender.png" alt="" class="price_img"> Пол</div>
          <label class="orange_dark2 mr10"><input type="radio" name="player_gender" value="m" <?=$bio_gender === 'm' ? 'checked' : ''?>> Мужской</label>
          <label class="orange_dark2"><input type="radio" name="player_gender" value="f" <?=$bio_gender === 'f' ? 'checked' : ''?>> Женский</label>
        </div>

        <div class="mb10">
          <div class="orange_dark2 bold mb3"><img src="/view/image/icons/city.png" alt="" class="price_img"> Город</div>
          <input type="text" name="city" value="<?=htmlspecialchars($bio_city)?>" maxlength="100" class="anketa_input">
        </div>

        <div class="mb10">
          <div class="orange_dark2 bold mb3"><img src="/view/image/icons/calendar.png" alt="" class="price_img"> Дата рождения</div>
          <input type="text" name="date" value="<?=htmlspecialchars($bio_date)?>" placeholder="31.01.1999" class="anketa_input">
          <div class="mt3">
            <label class="orange_dark2 font_12"><input type="checkbox" name="show_date" value="1" <?=$bio_date_y ? 'checked' : ''?>> Отображать только день и месяц</label>
          </div>
        </div>

        <div class="mb10">
          <div class="orange_dark2 bold mb3"><img src="/view/image/icons/anketa.png" alt="" class="price_img"> Анкета</div>
          <textarea rows="4" name="status" maxlength="255" class="anketa_input"><?=htmlspecialchars($bio_bio)?></textarea>
          <div class="c_orange3 font_12 mt2">До 255 символов</div>
        </div>

        <input type="hidden" name="save" value="1">
        <div class="cntr pt3 pb3">
          <button type="submit" class="bbtn_submit">
            <span class="bbtn"><span class="br"><span class="bc">Сохранить</span></span></span>
          </button>
        </div>
      </form>
    </div></div></div></div></div>
  </div>
<?php else: ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="prof_stats_list">
        <?php if ($bio_me !== ''): ?>
          <div class="prof_stat_row">
            <span class="prof_stat_key"><img src="/view/image/icons/about.png" alt="" class="price_img"><span>О себе</span></span>
            <span class="prof_stat_val"><?=htmlspecialchars($bio_me)?></span>
          </div>
        <?php endif; ?>
        <?php if ($bio_name !== ''): ?>
          <div class="prof_stat_row">
            <span class="prof_stat_key"><img src="/view/image/icons/name.png" alt="" class="price_img"><span>Имя</span></span>
            <span class="prof_stat_val"><?=htmlspecialchars($bio_name)?></span>
          </div>
        <?php endif; ?>
        <?php if ($bio_gender !== ''): ?>
          <div class="prof_stat_row">
            <span class="prof_stat_key"><img src="/view/image/icons/anketa_gender.png" alt="" class="price_img"><span>Пол</span></span>
            <span class="prof_stat_val"><?=$bio_gender === 'm' ? 'Мужской' : 'Женский'?></span>
          </div>
        <?php endif; ?>
        <?php if ($bio_city !== ''): ?>
          <div class="prof_stat_row">
            <span class="prof_stat_key"><img src="/view/image/icons/city.png" alt="" class="price_img"><span>Город</span></span>
            <span class="prof_stat_val"><?=htmlspecialchars($bio_city)?></span>
          </div>
        <?php endif; ?>
        <?php if ($bio_date !== ''): ?>
          <div class="prof_stat_row">
            <span class="prof_stat_key"><img src="/view/image/icons/calendar.png" alt="" class="price_img"><span>Дата рождения</span></span>
            <span class="prof_stat_val"><?=$core->formatDateY($bio_date, $bio_date_y)?></span>
          </div>
        <?php endif; ?>
        <?php if ($bio_bio !== ''): ?>
          <div class="prof_stat_row" style="flex-direction: column; align-items: flex-start; gap: 4px;">
            <span class="prof_stat_key"><img src="/view/image/icons/anketa.png" alt="" class="price_img"><span>Анкета</span></span>
            <div class="left c_brown4 font_13" style="font-weight: normal;"><?=nl2br(htmlspecialchars($bio_bio))?></div>
          </div>
        <?php endif; ?>
      </div>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="<?=$_my ? '/profile' : ('/view_profile?pet_id=' . (int)$user['id'])?>" class="mb_ttl back">Назад в профиль</a>
    </div></div></div>
  </div></div></div></div></div>
</div>
