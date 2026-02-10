
$(document).ready(function() {

    $('input').click(function(){
      $(this).select();
    });  
    $("#addrow").click(function(){
      $(".item-row:last").after('<tr class="item-row"><td class="item-name"><div class="delete-wpr"><a class="delete" href="javascript:;" title="Remove row">X</a></div><input name="ItemName[]" placeholder="Degree" class="cust form-control" required="required" /></td><td class="description"><input name="quantity[]" class="quantity form-control" placeholder="College/Institute" id="quantity"  class="cust form-control" required="required" /></td><td><input type="date"  name="weight[]" id="qty" class="qty form-control"  required="required"></td></tr>');
      if ($(".delete").length > 0) $(".delete").show();
    }); 
  $(document).on('click','.delete',function(){
    //$(".delete").on('click',function(){
      $(this).parents('.item-row').remove();
      if ($(".delete").length < 1) $(".delete").hide();
    });
      
  });