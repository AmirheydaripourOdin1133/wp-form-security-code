(function () {
  'use strict';

  if (typeof fscCaptcha === 'undefined') {
    return;
  }

  var boundForms = new WeakSet();
  var nativeFormSubmit = HTMLFormElement.prototype.submit;

  function parseAjaxResponse(res) {
    return res.text().then(function (text) {
      var json = null;

      if (text) {
        try {
          json = JSON.parse(text);
        } catch (err) {
          json = null;
        }
      }

      return {
        ok: res.ok,
        json: json,
        raw: text,
      };
    });
  }

  function postFormData(action, extra) {
    var body = new FormData();
    body.append('action', action);
    body.append('nonce', fscCaptcha.nonce);
    if (extra) {
      Object.keys(extra).forEach(function (key) {
        body.append(key, extra[key]);
      });
    }
    return fetch(fscCaptcha.ajaxUrl, {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
      },
      body: body,
    }).then(parseAjaxResponse);
  }

  function refreshField(root) {
    if (!root) {
      return Promise.resolve();
    }

    var tokenInput = root.querySelector('[data-fsc-token]');
    var img = root.querySelector('[data-fsc-img]');
    var codeInput = root.querySelector('.fsc-captcha-field__input');

    return postFormData('fsc_captcha_refresh')
      .then(function (result) {
        var json = result.json;
        if (!json || !json.success || !json.data) {
          return;
        }
        if (tokenInput) {
          tokenInput.value = json.data.token;
        }
        if (img) {
          img.src = json.data.image_url;
        }
        if (codeInput) {
          codeInput.value = '';
        }
      })
      .catch(function () {
        /* silent */
      });
  }

  function refreshAllIn(container) {
    var scope = container || document;
    var fields = scope.querySelectorAll('[data-fsc-captcha]');
    var tasks = [];

    fields.forEach(function (field) {
      tasks.push(refreshField(field));
    });

    return Promise.all(tasks);
  }

  function bindField(root) {
    if (!root || root.getAttribute('data-fsc-bound') === '1') {
      return;
    }

    root.setAttribute('data-fsc-bound', '1');

    var refreshBtn = root.querySelector('[data-fsc-refresh]');
    if (refreshBtn) {
      refreshBtn.addEventListener('click', function (e) {
        e.preventDefault();
        refreshField(root);
      });
    }
  }

  function bindAll(container) {
    var scope = container || document;
    scope.querySelectorAll('[data-fsc-captcha]').forEach(bindField);
  }

  function getCommentRespond(form) {
    return document.getElementById('respond') || form.closest('#respond') || form.parentElement;
  }

  function hideCommentError(form) {
    var respond = getCommentRespond(form);
    if (!respond) {
      return;
    }
    var notice = respond.querySelector('#fsc-comment-notice');
    if (notice) {
      notice.remove();
    }
  }

  function showCommentError(form, message) {
    var respond = getCommentRespond(form);
    if (!respond) {
      return;
    }

    hideCommentError(form);

    var notice = document.createElement('div');
    notice.id = 'fsc-comment-notice';
    notice.className = 'fsc-notice fsc-notice--error fsc-notice--visible';
    notice.setAttribute('role', 'alert');
    notice.setAttribute('aria-live', 'polite');
    notice.setAttribute('dir', 'rtl');

    var text = document.createElement('p');
    text.className = 'fsc-notice__text';
    text.textContent = message || fscCaptcha.i18n.genericError;

    var closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.className = 'fsc-notice__close';
    closeBtn.setAttribute('data-fsc-notice-close', '');
    closeBtn.setAttribute('aria-label', 'بستن');
    closeBtn.innerHTML = '<span aria-hidden="true">&times;</span>';
    closeBtn.addEventListener('click', function (e) {
      e.preventDefault();
      notice.remove();
    });

    notice.appendChild(text);
    notice.appendChild(closeBtn);
    respond.insertBefore(notice, form);

    window.requestAnimationFrame(function () {
      notice.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });
  }

  function setCommentLoading(form, loading) {
    form.classList.toggle('fsc-comment-form--loading', loading);
    var submit = form.querySelector('[type="submit"], button[type="submit"], input[type="submit"]');
    if (submit) {
      submit.disabled = loading;
    }
  }

  function resetCommentFormState(form) {
    form.removeAttribute('data-fsc-checking');
    setCommentLoading(form, false);
  }

  function getCommentPass(json) {
    if (!json || !json.success) {
      return '';
    }
    if (json.data && json.data.pass) {
      return json.data.pass;
    }
    if (json.pass) {
      return json.pass;
    }
    return '';
  }

  function getCommentErrorMessage(result) {
    var json = result.json;

    if (json && json.data && json.data.message) {
      return json.data.message;
    }

    if (result.raw === '-1' || result.raw === '0') {
      return fscCaptcha.i18n.genericError;
    }

    return fscCaptcha.i18n.genericError;
  }

  function submitCommentFormNative(form, pass) {
    var oldPass = form.querySelector('input[name="fsc_comment_pass"]');
    if (oldPass) {
      oldPass.remove();
    }

    var hidden = document.createElement('input');
    hidden.type = 'hidden';
    hidden.name = 'fsc_comment_pass';
    hidden.value = pass;
    form.appendChild(hidden);

    form.setAttribute('data-fsc-submitting', '1');
    nativeFormSubmit.call(form);
  }

  function onCommentFormSubmit(e) {
    var form = e.currentTarget;

    if (form.getAttribute('data-fsc-submitting') === '1') {
      return;
    }

    if (form.getAttribute('data-fsc-checking') === '1') {
      e.preventDefault();
      e.stopImmediatePropagation();
      return;
    }

    e.preventDefault();
    e.stopImmediatePropagation();

    var captchaRoot = form.querySelector('[data-fsc-captcha]');
    var codeInput = captchaRoot ? captchaRoot.querySelector('.fsc-captcha-field__input') : null;
    var tokenInput = captchaRoot ? captchaRoot.querySelector('[data-fsc-token]') : null;
    var code = codeInput ? codeInput.value.trim() : '';
    var token = tokenInput ? tokenInput.value : '';

    if (!code || !token) {
      showCommentError(form, fscCaptcha.i18n.captchaRequired);
      return;
    }

    hideCommentError(form);
    setCommentLoading(form, true);
    form.setAttribute('data-fsc-checking', '1');

    postFormData('fsc_comment_check', {
      fsc_captcha: code,
      fsc_captcha_token: token,
    })
      .then(function (result) {
        if (form.getAttribute('data-fsc-checking') !== '1') {
          return;
        }

        var pass = getCommentPass(result.json);

        if (pass) {
          submitCommentFormNative(form, pass);
          return;
        }

        resetCommentFormState(form);
        showCommentError(form, getCommentErrorMessage(result));
        refreshField(captchaRoot);
      })
      .catch(function () {
        if (form.getAttribute('data-fsc-checking') !== '1') {
          return;
        }

        resetCommentFormState(form);
        showCommentError(form, fscCaptcha.i18n.genericError);
        refreshField(captchaRoot);
      });
  }

  function bindCommentForm(form) {
    if (!form || boundForms.has(form)) {
      return;
    }

    if (!form.querySelector('[data-fsc-captcha]')) {
      return;
    }

    boundForms.add(form);
    form.setAttribute('data-fsc-comment-bound', '1');
    form.addEventListener('submit', onCommentFormSubmit, true);
  }

  function collectCommentForms(scope) {
    var forms = new Set();
    scope.querySelectorAll('#commentform, form.comment-form').forEach(function (form) {
      forms.add(form);
    });
    return forms;
  }

  function bindCommentForms(container) {
    collectCommentForms(container || document).forEach(bindCommentForm);
  }

  function onReady(fn) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', fn);
    } else {
      fn();
    }
  }

  onReady(function () {
    bindAll(document);
    bindCommentForms(document);

    document.addEventListener('wpcf7invalid', function (e) {
      refreshAllIn(e.target);
    });
    document.addEventListener('wpcf7spam', function (e) {
      refreshAllIn(e.target);
    });
    document.addEventListener('wpcf7mailsent', function (e) {
      refreshAllIn(e.target);
    });
    document.addEventListener('wpcf7mailfailed', function (e) {
      refreshAllIn(e.target);
    });

    if (typeof MutationObserver !== 'undefined') {
      var observer = new MutationObserver(function (mutations) {
        mutations.forEach(function (mutation) {
          mutation.addedNodes.forEach(function (node) {
            if (node.nodeType !== 1) {
              return;
            }
            if (node.matches && node.matches('[data-fsc-captcha]')) {
              bindField(node);
            } else if (node.querySelectorAll) {
              node.querySelectorAll('[data-fsc-captcha]').forEach(bindField);
            }
            if (node.matches && (node.matches('#commentform') || node.matches('form.comment-form'))) {
              bindCommentForm(node);
            } else if (node.querySelectorAll) {
              bindCommentForms(node);
            }
          });
        });
      });

      observer.observe(document.documentElement, {
        childList: true,
        subtree: true,
      });
    }
  });
})();
