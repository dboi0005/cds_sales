app.controller(
	"FormLoginController",
	function ($scope, $http, $routeParams, $location, Global) {
		$scope.isLoading = false;

		$scope.logoUrl = Global.BaseUrl("assets/images/logo.png");

		$scope.FORM = {
			USERNAME: "",
			PASSWORD: "",
			RECOVERUSERNAME: "",
			RECOVERPASSWORD: "",
			TOKEN: "",
		};

		//Submit data from form to database for insert or update
		$scope.Submit_Form_Login = function () {
			$scope.FORM.TOKEN = GLOBAL_FIREBASE_TOKEN;

			if (navigator.geolocation) {
				navigator.geolocation.getCurrentPosition(
					(position) => {
						const { latitude, longitude } = position.coords;
						console.log(`Latitude: ${latitude}, Longitude: ${longitude}`);
						$scope.FORM.isSubmit = true;
						$http
							.post(
								Global.BaseUrl("submit-form-login"),
								$scope.FORM,
								Global.AjaxConfig()
							)
							.then(
								function (response) {
									$scope.FORM.isSubmit = false;

									if (response.data.error != "") {
										Global.Alert(response.data.error, "System");
									} else {
										Global.Toast("Welcome to SMS!");
										$http
											.post(
												Global.BaseUrl("store-coordinates"),
												{
													latitude: latitude,
													longitude: longitude,
												},
												Global.AjaxConfig()
											)
											.then(function (response) {
												if (response.data.error != "") {
													Global.Alert(response.data.error, "System");
												} else {
													Global.Toast("Coordinates stored successfully");
													window.location.href = response.data.success.redirect;
												}
											});
									}
								},
								function (err) {
									Global.Alert(err.statusText, "System");
									$scope.FORM.isSubmit = false;
								}
							);
					},
					(error) => {
						console.warn("Geolocation error: ", error.message);
						// Proceed with login even if location is not available
						$scope.FORM.isSubmit = true;
						$http
							.post(
								Global.BaseUrl("submit-form-login"),
								$scope.FORM,
								Global.AjaxConfig()
							)
							.then(
								function (response) {
									$scope.FORM.isSubmit = false;

									if (response.data.error != "") {
										Global.Alert(response.data.error, "System");
									} else {
										Global.Toast("Welcome to SMS!");
										window.location.href = response.data.success.redirect;
									}
								},
								function (err) {
									Global.Alert(err.statusText, "System");
									$scope.FORM.isSubmit = false;
								}
							);
					}
				);
			} else {
				console.warn("Geolocation is not supported by this browser.");
				// Proceed with login even if geolocation is not supported
				$scope.FORM.isSubmit = true;
				$http
					.post(
						Global.BaseUrl("submit-form-login"),
						$scope.FORM,
						Global.AjaxConfig()
					)
					.then(
						function (response) {
							$scope.FORM.isSubmit = false;

							if (response.data.error != "") {
								Global.Alert(response.data.error, "System");
							} else {
								Global.Toast("Welcome to SMS!");
								window.location.href = response.data.success.redirect;
							}
						},
						function (err) {
							Global.Alert(err.statusText, "System");
							$scope.FORM.isSubmit = false;
						}
					);
			}
		};

		$scope.Forgot_Password = function () {
			$scope.FORM.isSubmit = true;
			$http
				.post(
					Global.BaseUrl() + "account/forgot-password",
					$scope.FORM,
					Global.AjaxConfig()
				)
				.then(
					function (response) {
						$scope.FORM.isSubmit = false;

						if (response.data.ERROR != "") {
							Global.Alert(response.data.ERROR, "System");
						} else {
							Global.Toast(
								"Account recovery details will be sent to you shortly."
							);
							$scope.FORM.RECOVERUSERNAME = "";
							$scope.FORM.RECOVERNUMBER = "";
						}
					},
					function (err) {
						Global.Alert(err.statusText, "System");
						$scope.FORM.isSubmit = false;
					}
				);

			$("#myModal").modal("hide");
		};

		$scope.Submit_Forgot_Password = function () {
			var $captcha = $("#recaptcha"),
				response = grecaptcha.getResponse();
			if (response.length === 0) {
				$(".msg-recaptcha").text("reCAPTCHA is mandatory.");
			} else {
				$scope.Forgot_Password();
			}
		};

		$scope.Init = function () {};
	}
);
