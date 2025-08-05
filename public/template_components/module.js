var app = angular.module('mod',[]);

app.controller('ctr',function($scope) {
	$scope.name = "Hello Angular JS";
	$scope.obj = {name:"Sufi Ali Ahmad", Age:22};
	$scope.img = "Ali.jpg";
	$scope.var = false;

	$scope.array = ['C++','Java','PHP','C#'];

	$scope.x = 0;

	$scope.increment = function(){
		$scope.x++;
	}

	$scope.reset = function(){
		$scope.x = 0;
	}
	
});