(function(api,$){
  if(!api || !api.previewer){ return; }

  api('codersly_selected_homepage_id', function(value){
    value.bind(function(newVal){
      var id = parseInt(newVal, 10);
      if(window.CODERSLY_HOME_PREVIEW && window.CODERSLY_HOME_PREVIEW.urls && window.CODERSLY_HOME_PREVIEW.urls[id]){
        api.previewer.previewUrl.set(window.CODERSLY_HOME_PREVIEW.urls[id]);
        api.previewer.refresh();
      }
    });
  });
})(wp.customize, jQuery);
