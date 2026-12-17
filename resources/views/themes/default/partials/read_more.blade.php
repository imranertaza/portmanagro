<style>
  .read-more-toggle {
    background: none;
    border: 0;
    padding: 0;
    margin: 0 0 0 4px;
    display: inline;
    vertical-align: baseline;
    font-family: inherit;
    font-size: inherit;
    font-weight: 700;
    line-height: inherit;
    color: var(--green-d, #1f6b36);
    text-decoration: underline;
    cursor: pointer;
  }

  .read-more-toggle:hover {
    color: var(--orange, #d9822b);
  }
</style>
<script>
  (function () {
    var segmenter = (typeof Intl !== 'undefined' && typeof Intl.Segmenter === 'function')
      ? new Intl.Segmenter(undefined, { granularity: 'grapheme' })
      : null;

    function toChars(str) {
      if (segmenter) {
        return Array.from(segmenter.segment(str), function (s) { return s.segment; });
      }
      return Array.from(str);
    }

    function normalizeText(str) {
      return (str || '').replace(/\s+/g, ' ');
    }

    function countVisibleChars(root) {
      var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, null);
      var parts = [];
      var node;
      while ((node = walker.nextNode())) {
        var normalized = normalizeText(node.nodeValue);
        if (normalized) parts.push(normalized);
      }
      return toChars(parts.join('').trim()).length;
    }

    function buildPreview(sourceEl, limit) {
      var clone = sourceEl.cloneNode(true);
      clone.removeAttribute('hidden');
      var walker = document.createTreeWalker(clone, NodeFilter.SHOW_TEXT, null);
      var remaining = limit;
      var cutoffNode = null;
      var started = false;
      var node;

      while ((node = walker.nextNode())) {
        var val = normalizeText(node.nodeValue);
        if (!started) {
          val = val.replace(/^\s+/, '');
          if (!val) {
            node.nodeValue = '';
            continue;
          }
          started = true;
        }
        var chars = toChars(val);
        if (chars.length <= remaining) {
          node.nodeValue = val;
          remaining -= chars.length;
          if (remaining === 0) {
            cutoffNode = node;
            break;
          }
        } else {
          node.nodeValue = chars.slice(0, remaining).join('').replace(/\s+$/, '');
          cutoffNode = node;
          break;
        }
      }

      if (cutoffNode) {
        cutoffNode.nodeValue = cutoffNode.nodeValue.replace(/\s+$/, '') + '...';
        var cur = cutoffNode;
        while (cur && cur !== clone) {
          while (cur.nextSibling) {
            cur.nextSibling.remove();
          }
          cur = cur.parentNode;
        }
      }

      return clone;
    }

    function attachInlineControl(wrapper, btn) {
      var lastEl = wrapper.lastElementChild;
      if (lastEl && /^(P|DIV|SPAN|LI|BLOCKQUOTE)$/i.test(lastEl.tagName)) {
        lastEl.appendChild(btn);
      } else {
        wrapper.appendChild(btn);
      }
    }

    document.querySelectorAll('.js-read-more').forEach(function (container) {
      if (container.dataset.readMoreInit === '1') return;
      container.dataset.readMoreInit = '1';

      var limit = parseInt(container.dataset.limit || '332', 10);
      if (!limit || limit < 1) limit = 332;

      var totalChars = countVisibleChars(container);
      if (totalChars <= limit) return;

      var fullWrap = document.createElement('div');
      fullWrap.className = 'read-more-full';
      while (container.firstChild) {
        fullWrap.appendChild(container.firstChild);
      }

      var previewWrap = buildPreview(fullWrap, limit);
      previewWrap.className = 'read-more-preview';
      previewWrap.hidden = false;
      fullWrap.hidden = true;

      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'read-more-toggle';
      btn.setAttribute('aria-expanded', 'false');
      btn.textContent = 'More';

      btn.addEventListener('click', function () {
        var expanded = btn.getAttribute('aria-expanded') === 'true';
        if (expanded) {
          fullWrap.hidden = true;
          previewWrap.hidden = false;
          btn.setAttribute('aria-expanded', 'false');
          btn.textContent = 'More';
          attachInlineControl(previewWrap, btn);
        } else {
          previewWrap.hidden = true;
          fullWrap.hidden = false;
          btn.setAttribute('aria-expanded', 'true');
          btn.textContent = 'Less';
          attachInlineControl(fullWrap, btn);
        }
      });

      attachInlineControl(previewWrap, btn);
      container.appendChild(previewWrap);
      container.appendChild(fullWrap);
    });
  })();
</script>
