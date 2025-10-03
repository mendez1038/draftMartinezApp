'use strict';
(function() {
    setInterval(function () {
        var forms = $('form');
        for (let i = 0; i < forms.length; i++) {
            for (let j = 0; j < forms[i].length; j++) {
                var value=$.trim($(forms[i][j]).val()); 
                if(value.length>0){
                    $(forms[i][j]).siblings().addClass('sta-top');
                } else {
                    $(forms[i][j]).siblings().removeClass('sta-top');
                }   
            }  
        }
      }
    ),1000;
  
  })();