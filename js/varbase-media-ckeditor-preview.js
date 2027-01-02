/**
 * @file
 * Tells the other scripts about a video that CKEditor 5 adds as a preview.
 */

((Drupal, once) => {
  // A video that waits for the yes of the visitor.
  const waiting = 'iframe[data-src]:not([src])';

  function showPicture(iframe) {
    if (iframe.dataset.thumbnail) {
      iframe.style.background = `url("${iframe.dataset.thumbnail}") center / cover`;
    }
  }

  function attachToPreviews(changes) {
    changes
      .flatMap(({ addedNodes }) => [...addedNodes])
      .filter(
        (node) =>
          node.nodeType === Node.ELEMENT_NODE && node.querySelector(waiting),
      )
      .forEach((node) => {
        Drupal.attachBehaviors(node);
        // The first video of a site gets its question on the next page load.
        node.querySelectorAll(waiting).forEach(showPicture);
      });
  }

  Drupal.behaviors.varbaseMediaCKEditorPreview = {
    attach() {
      once('varbase-media-ckeditor-preview', 'body').forEach((body) => {
        new MutationObserver(attachToPreviews).observe(body, {
          childList: true,
          subtree: true,
        });
      });
    },
  };
})(Drupal, once);
