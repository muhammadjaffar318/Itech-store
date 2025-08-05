$(document).ready(function() {
	    "use strict";
		
		$('#product').on('submit',function(){
		$.ajax({
			url: $(this).attr('action'),
			type: "POST",
			data: $(this).serialize(),
			dataType: 'json',
			success: function(data){
				if(data.msg)
				{
					$('#product_reset').trigger('click');
					$('#serial').focus();
					$('#msgs').html("<div class='alert alert-success'>Product Inserted</div>");
				}},
				error: function(){
					$('#product_reset').trigger('click');
					$('#msgs').html("<div class='alert alert-danger'>Product Not Inserted</div>");
				}
			});
		});
		
		$('#dealer').on('submit',function(){
		$.ajax({
			url: $(this).attr('action'),
			type: "POST",
			data: $(this).serialize(),
			dataType: 'json',
			success: function(data){
				if(data.value)
				{
					$('#dealer_reset').trigger('click');
					$('#licence_no').focus();
					$('#msgs').html("<div class='alert alert-success'>Dealer Inserted</div>");
				}},
				error: function(){
					$('#dealer_reset').trigger('click');
					$('#licence_no').focus();
					$('#msgs').html("<div class='alert alert-danger'>Dealer Not Inserted</div>");
				}
			});
		});
		
		$('#customer').on('submit',function(){
		$.ajax({
			url: $(this).attr('action'),
			type: "POST",
			data: $(this).serialize(),
			dataType: 'json',
			success: function(data){
				if(data.value)
				{
					$('#customer_reset').trigger('click');
					$('#licence_no').focus();
					$('#msgs').html("<div class='alert alert-success'>Customer Inserted</div>");
				}},
				error: function(){
					$('#customer_reset').trigger('click');
					$('#licence_no').focus();
					$('#msgs').html("<div class='alert alert-danger'>Customer Not Inserted</div>");
				}
			});
		});
		
		$('#editCustomer').on('submit',function(){
		$.ajax({
			url: $(this).attr('action'),
			type: "POST",
			data: $(this).serialize(),
			dataType: 'json',
			success: function(data){
				if(data.value)
				{
					$('#msgs').html("<div class='alert alert-success'>Customer Updated</div>");
				}},
				error: function(){
					$('#msgs').html("<div class='alert alert-danger'>Customer Not Updated</div>");
				}
			});
		});
		
		$('#editDealer').on('submit',function(){
		$.ajax({
			url: $(this).attr('action'),
			type: "POST",
			data: $(this).serialize(),
			dataType: 'json',
			success: function(data){
				if(data.value)
				{
					$('#msgs').html("<div class='alert alert-success'>Dealer Updated</div>");
				}},
				error: function(){
					$('#msgs').html("<div class='alert alert-danger'>Dealer Not Updated</div>");
				}
			});
		});
		
		$('#editProduct').on('submit',function(){
		$.ajax({
			url: $(this).attr('action'),
			type: "POST",
			data: $(this).serialize(),
			dataType: 'json',
			success: function(data){
				if(data.value)
				{
					$('#msgs').html("<div class='alert alert-success'>Product Updated</div>");
				}},
				error: function(){
					$('#msgs').html("<div class='alert alert-danger'>Product Not Updated</div>");
				}
			});
		});
		
		$('#sales').on('submit',function(){
		$.ajax({
			url: $(this).attr('action'),
			type: "POST",
			data: $(this).serialize(),
			dataType: 'json',
			success: function(data){
				if(data.value)
				{ 
					$('#sales_reset').trigger('click');
					//alert(data.sum_amount);
					$('#list').prepend('<tr><td>' + data.product_name + '</td><td>' + data.price + '</td><td>' + data.qty +
					 '</td><td>' + data.amount + '</td><td>' + data.profit + 
					 '</td><td><button class="btn btn-danger btn-sm">Cancel</button></td></tr>'); 
					 
					$('#auto').focus();
				}},
				error: function(){
					$('#sales_reset').trigger('click');
					alert();
					$('#auto').focus();
				}
			});
		});
		
});