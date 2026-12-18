/* ==========================================================
   Laravel × MySQL BBS — UI script
   - Lottie の読み込み
   - スクロール時のフェードイン
   - 投稿検索 / 空状態
   - 削除確認モーダル
   - フォームバリデーション (PostRequest と同じルール)
   - 完了トースト
   ========================================================== */
(function () {
  'use strict';

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  var animations = [];

  /* ---------- Lottie ---------- */
  // data-lottie="hero-chat" のように名前を書くと lottie/hero-chat.json を再生する。
  // js/lottie-data.js があればそちらのデータを使うので、file:// で開いても動く。
  function loadLottie(el, force) {
    if (!window.lottie || el.dataset.loaded) return null;
    var name = el.dataset.lottie;
    var data = window.BBS_LOTTIE && window.BBS_LOTTIE[name];
    var opts = {
      container: el,
      renderer: 'svg',
      loop: el.dataset.loop !== 'false',
      autoplay: false,
      rendererSettings: { preserveAspectRatio: 'xMidYMid meet' }
    };
    if (data) opts.animationData = JSON.parse(JSON.stringify(data));
    else opts.path = (el.dataset.base || '/lottie/') + name + '.json';

    var anim = window.lottie.loadAnimation(opts);
    el.dataset.loaded = '1';
    anim.addEventListener('DOMLoaded', function () {
      if (reduceMotion.matches) {
        // 動きを減らす設定のときは完成形のフレームで止める
        anim.goToAndStop(el.dataset.still ? Number(el.dataset.still) : anim.totalFrames - 1, true);
      } else if (force || el.dataset.autoplay !== 'false') {
        anim.play();
      }
    });
    animations.push(anim);
    return anim;
  }

  function initLotties(root) {
    (root || document).querySelectorAll('[data-lottie]').forEach(function (el) {
      if (el.dataset.autoplay !== 'false') loadLottie(el);
    });
  }

  reduceMotion.addEventListener && reduceMotion.addEventListener('change', function (e) {
    animations.forEach(function (a) { e.matches ? a.goToAndStop(a.totalFrames - 1, true) : a.play(); });
  });

  // 画面外のアニメーションは止めて負荷を下げる
  function pauseOffscreen() {
    if (!('IntersectionObserver' in window)) return;
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        var anim = animations.find(function (a) { return a.wrapper === entry.target; });
        if (!anim || reduceMotion.matches) return;
        entry.isIntersecting ? anim.play() : anim.pause();
      });
    });
    animations.forEach(function (a) { if (a.loop) io.observe(a.wrapper); });
  }

  /* ---------- Reveal on scroll ---------- */
  function initReveal() {
    var items = document.querySelectorAll('.reveal');
    if (!('IntersectionObserver' in window) || reduceMotion.matches) {
      items.forEach(function (el) { el.classList.add('is-visible'); });
      return;
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-visible');
        io.unobserve(entry.target);
      });
    }, { rootMargin: '0px 0px -40px 0px' });
    items.forEach(function (el, i) {
      el.style.transitionDelay = (i % 3) * 80 + 'ms';
      io.observe(el);
    });
  }

  /* ---------- Search + empty state ---------- */
  function initSearch() {
    var input = document.getElementById('post-search');
    var list = document.getElementById('post-list');
    var empty = document.getElementById('empty-state');
    var meta = document.getElementById('post-count');
    if (!list || !empty) return;
    var items = Array.prototype.slice.call(list.children);

    function update() {
      var q = input ? input.value.trim().toLowerCase() : '';
      var shown = 0;
      items.forEach(function (li) {
        var hit = !q || li.textContent.toLowerCase().indexOf(q) !== -1;
        li.hidden = !hit;
        if (hit) shown++;
      });
      var none = shown === 0;
      empty.hidden = !none;
      list.hidden = none;
      if (meta) meta.textContent = q ? '検索結果 · ' + shown + ' posts' : '新しい順 · ' + items.length + ' posts';
      var title = empty.querySelector('[data-empty-title]');
      var text = empty.querySelector('[data-empty-text]');
      if (title && text) {
        title.textContent = items.length ? 'No posts found' : 'No posts yet';
        text.textContent = items.length
          ? '「' + q + '」に一致する投稿はありません。'
          : 'まだ投稿がありません。最初の投稿をしてみましょう。';
      }
      if (none) loadLottie(empty.querySelector('[data-lottie]'), true);
    }
    if (input) input.addEventListener('input', update);
    update();
  }

  /* ---------- Modal ---------- */
  function openModal(modal) {
    modal.hidden = false;
    modal._returnFocus = document.activeElement;
    requestAnimationFrame(function () { modal.classList.add('is-open'); });
    modal.querySelectorAll('[data-lottie]').forEach(function (el) {
      if (loadLottie(el, true)) return;
      var a = animations.find(function (x) { return x.wrapper === el; });
      if (a && !reduceMotion.matches) a.goToAndPlay(0, true);
    });
    var focusEl = modal.querySelector('[data-autofocus]') || modal.querySelector('button');
    if (focusEl) focusEl.focus();
  }

  function closeModal(modal) {
    modal.classList.remove('is-open');
    setTimeout(function () { modal.hidden = true; }, reduceMotion.matches ? 0 : 250);
    if (modal._returnFocus) modal._returnFocus.focus();
  }

  function initDelete() {
    var form = document.getElementById('delete_post');
    var modal = document.getElementById('delete-modal');
    if (!form || !modal) return;
    form.addEventListener('submit', function (e) {
      if (form.dataset.confirmed) return;
      e.preventDefault();
      openModal(modal);
    });
    modal.querySelector('[data-confirm]').addEventListener('click', function () {
      form.dataset.confirmed = '1';
      form.submit();
    });
    modal.querySelectorAll('[data-close]').forEach(function (b) {
      b.addEventListener('click', function () { closeModal(modal); });
    });
    modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(modal); });
    modal.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeModal(modal); });
  }

  /* ---------- Form validation ---------- */
  // app/Http/Requests/PostRequest.php と同じルール・メッセージ (文字数の上限は data-max で受け取る)
  function charCount(value) { return Array.from(value).length; }

  var rules = {
    title: [
      { test: function (v) { return v.length > 0; }, msg: 'タイトルは必須です' },
      { test: function (v) { return charCount(v) >= 3; }, msg: '3 文字以上入力してください' }
    ],
    body: [
      { test: function (v) { return v.length > 0; }, msg: '本文は必須です' }
    ]
  };

  function validateField(field) {
    var input = field.querySelector('input, textarea');
    var box = field.querySelector('.error');
    var value = input.value.trim();
    var max = Number(input.dataset.max);
    var failed = (rules[input.name] || []).find(function (r) { return !r.test(value); });
    if (!failed && max && charCount(value) > max) failed = { msg: max + ' 文字以内で入力してください' };
    field.classList.toggle('has-error', !!failed);
    input.setAttribute('aria-invalid', failed ? 'true' : 'false');
    if (box) {
      box.hidden = !failed;
      if (failed) {
        box.querySelector('span').textContent = failed.msg;
        // 揺れるアニメーションを毎回再生する
        box.style.animation = 'none';
        void box.offsetWidth;
        box.style.animation = '';
      }
    }
    return !failed;
  }

  function initForm() {
    var form = document.querySelector('[data-post-form]');
    if (!form) return;
    var fields = form.querySelectorAll('.field');
    var body = form.querySelector('textarea[name="body"]');
    var count = form.querySelector('[data-count]');
    var pen = form.parentNode.querySelector('[data-lottie="writing"]');
    var typingTimer;

    function updateCount() {
      if (!count) return;
      var length = charCount(body.value);
      count.textContent = length + ' 文字';
      count.classList.toggle('is-over', length > Number(body.dataset.max));
    }

    // 入力中だけペンのアニメーションを速く動かす
    form.addEventListener('input', function (e) {
      var field = e.target.closest('.field');
      if (field && field.classList.contains('has-error')) validateField(field);
      updateCount();
      var anim = pen && animations.find(function (a) { return a.wrapper === pen; });
      if (anim && !reduceMotion.matches) {
        anim.setSpeed(2);
        clearTimeout(typingTimer);
        typingTimer = setTimeout(function () { anim.setSpeed(1); }, 600);
      }
    });

    form.addEventListener('submit', function (e) {
      // 完了アニメーション中の二重送信を防ぐ
      if (form.dataset.sent) { e.preventDefault(); return; }
      var ok = true;
      fields.forEach(function (f) { if (!validateField(f)) ok = false; });
      if (!ok) {
        e.preventDefault();
        var first = form.querySelector('.has-error input, .has-error textarea');
        if (first) first.focus();
        return;
      }
      var modal = document.getElementById('success-modal');
      if (modal) {
        // 完了アニメーションを見せてから送信する
        e.preventDefault();
        form.dataset.sent = '1';
        openModal(modal);
        setTimeout(function () { form.submit(); }, reduceMotion.matches ? 300 : 1400);
      }
    });
    // ブラウザの「戻る」で復元されたときは、送信前の状態に戻す
    window.addEventListener('pageshow', function (e) {
      if (!e.persisted || !form.dataset.sent) return;
      delete form.dataset.sent;
      var modal = document.getElementById('success-modal');
      if (modal) closeModal(modal);
    });
    updateCount();
  }

  /* ---------- Toast ---------- */
  // session('status') の内容を data-message で受け取って表示する
  function initToast() {
    var toast = document.getElementById('toast');
    if (!toast || !toast.dataset.message) return;

    toast.querySelector('[data-toast-text]').textContent = toast.dataset.message;
    toast.hidden = false;
    loadLottie(toast.querySelector('[data-lottie]'), true);
    requestAnimationFrame(function () {
      requestAnimationFrame(function () { toast.classList.add('is-shown'); });
    });
    setTimeout(function () { toast.classList.remove('is-shown'); }, 3200);
  }

  document.addEventListener('DOMContentLoaded', function () {
    initLotties();
    initReveal();
    initSearch();
    initDelete();
    initForm();
    initToast();
    pauseOffscreen();
  });
})();
