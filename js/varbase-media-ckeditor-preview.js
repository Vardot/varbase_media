/**
 * @file
 * Tells the other scripts about a video that CKEditor 5 adds as a preview.
 */

((Drupal, once) => {
  function attachToPreviews(changes) {
    changes
      .flatMap(({ addedNodes }) => [...addedNodes])
      .filter(
        (node) =>
          node.nodeType === Node.ELEMENT_NODE &&
          node.querySelector('iframe[data-src]:not([src])'),
      )
      .forEach((node) => Drupal.attachBehaviors(node));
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
