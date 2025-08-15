<!DOCTYPE html>
<html lang="en">
<head>
	@include('layouts.head')

</head>
<body>
	<div>
		@include('partials.navbar')
		@include('partials.sidebar')
		

		@yield('content')
	</div>
	@include('layouts.loading')
	@include('layouts.script')
	@yield('additional_script')
</body>
</html>
