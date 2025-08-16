app.controller(
	"PageMonitoringController",
	function ($scope, $http, $mdDialog, $location, Global) {
		Global.Set_Page("Monitoring");

		$scope.Me = function () {
			return Global.Me();
		};

		$scope.users = [];

		var curr = new Date();
		var first = curr.getDate() - curr.getDay();
		var last = first + 6;

		$scope.search = {
			dateFrom: new Date(curr.setDate(first)),
			dateTo: new Date(curr.setDate(last)),
			name: "",
		};

		$scope.Search_Form = function () {
			Global.Page().isLoading = true;

			var OPTIONS = {
				name: $scope.search.name,
				dateFrom: $scope.search.dateFrom
					? $scope.search.dateFrom.toISOString().split("T")[0]
					: null,
				dateTo: $scope.search.dateTo
					? $scope.search.dateTo.toISOString().split("T")[0]
					: null,
			};

			return $http
				.post(
					Global.BaseUrl("monitoring/get-users"),
					OPTIONS,
					Global.AjaxConfig()
				)
				.then(function (response) {
					if (response.data.ERROR) {
						Global.Alert(response.data.ERROR);
					} else {
						$scope.users = response.data.map((user) => ({
							id: user.ID,
							name: `${user.FIRSTNAME} ${user.LASTNAME}`,
							latitude: user.LATITUDE,
							longitude: user.LONGITUDE,
							time: user.CREATEDDATETIME,
						}));
					}
					$scope.InitializeLocation();
					Global.Page().isLoading = false;
					return true;
				})
				.catch(function (err) {
					Global.Page().isLoading = false;
					Global.Alert("Error searching users: " + err.message);
					return false;
				});
		};

		$scope.InitializeLocation = function () {
			function getLocation() {
				if (navigator.geolocation) {
					navigator.geolocation.getCurrentPosition(onSuccess, onError);
				} else {
					console.error(`Geolocation is not supported by this browser.`);
				}
			}

			function onSuccess(position) {
				const { latitude, longitude } = position.coords;
				initializeMap(latitude, longitude);
			}

			function onError(error) {
				const errorMessages = {
					1: "User denied the request for Geolocation.",
					2: "Location information is unavailable.",
					3: "The request to get user location timed out.",
				};
				console.error(
					errorMessages[error.code] || "An unknown error occurred."
				);
			}

			function initializeMap(latitude, longitude) {
				mapboxgl.accessToken =
					"pk.eyJ1IjoicnlsZXphbWF5bGEiLCJhIjoiY20zY2Npa3Z4MTZ4dDJrc2E5MXE1aWI0aiJ9.lNGYuk8cSlhouFZdkoT3Yw";

				const mapContainer = document.getElementById("map");
				if (mapContainer) {
					while (mapContainer.firstChild) {
						mapContainer.removeChild(mapContainer.firstChild);
					}
				}

				const $mapElement = angular
					.element("#map")
					.css("height", angular.element(window).height() * 0.6);

				angular.element(window).on("resize", () => {
					$mapElement.css("height", angular.element(window).height() * 0.6);
				});

				if ($scope.users.length > 0) {
					const bounds = new mapboxgl.LngLatBounds();

					$scope.users.forEach((user) => {
						bounds.extend([user.longitude, user.latitude]);
					});

					map = new mapboxgl.Map({
						container: "map",
						style: "mapbox://styles/mapbox/outdoors-v12",
						bounds: bounds,
						fitBoundsOptions: { padding: 50 },
					});
				} else {
					map = new mapboxgl.Map({
						container: "map",
						style: "mapbox://styles/mapbox/outdoors-v12",
						center: [longitude, latitude],
						zoom: 14,
					});
				}

				map.on("load", () => {
					if (!map.hasControls) {
						map.addControl(new mapboxgl.NavigationControl(), "top-right");
						map.addControl(new mapboxgl.FullscreenControl(), "top-right");
						map.addControl(new mapboxgl.ScaleControl(), "bottom-right");
						map.addControl(new mapboxgl.GeolocateControl(), "top-right");

						map.hasControls = true; // Custom flag to track controls
					}
					map.loadImage("assets/images/cerebro-pin.png", (error, image) => {
						if (error) {
							console.error("Error loading custom marker image:", error);
							return;
						}
						if (!map.hasImage("custom-marker")) {
							map.addImage("custom-marker", image, { pixelRatio: 20 });
						}
					});
					updateUserMarkers();
				});

				map.on("error", (e) =>
					console.error("An error occurred with Mapbox:", e)
				);
			}

			function updateUserMarkers() {
				if (map.getSource("users")) {
					map.getSource("users").setData({
						type: "FeatureCollection",
						features: $scope.users.map((user) => ({
							type: "Feature",
							geometry: {
								type: "Point",
								coordinates: [user.longitude, user.latitude],
							},
							properties: {
								name: user.name,
								time: formatTime(user.time),
							},
						})),
					});
				} else {
					map.addSource("users", {
						type: "geojson",
						data: {
							type: "FeatureCollection",
							features: $scope.users.map((user) => ({
								type: "Feature",
								geometry: {
									type: "Point",
									coordinates: [user.longitude, user.latitude],
								},
								properties: {
									name: user.name,
									time: formatTime(user.time),
								},
							})),
						},
					});
				}

				if (map.getLayer("user-markers")) {
					map.removeLayer("user-markers");
				}

				map.addLayer({
					id: "user-markers",
					type: "symbol",
					source: "users",
					layout: {
						"icon-image": "custom-marker",
						"icon-size": 1.5,
						"text-field": ["get", "name"],
						"text-offset": [0, 1.5],
						"text-anchor": "top",
					},
				});

				map.on("click", "user-markers", (e) => {
					const { coordinates } = e.features[0].geometry;
					const { time } = e.features[0].properties;

					new mapboxgl.Popup({ closeOnClick: true })
						.setLngLat(coordinates)
						.setHTML(
							`<div style="font-family: Arial, sans-serif; font-size: 14px; color: #555;">
								<span>Timestamp: ${time}</span>
							</div>`
						)
						.addTo(map);
				});

				map.on("mouseenter", "user-markers", () => {
					map.getCanvas().style.cursor = "pointer";
				});

				map.on("mouseleave", "user-markers", () => {
					map.getCanvas().style.cursor = "";
				});
			}

			function formatTime(timeString) {
				const date = new Date(timeString);
				let hours = date.getHours();
				const minutes = date.getMinutes();
				const ampm = hours >= 12 ? "PM" : "AM";
				hours = hours % 12 || 12;
				const formattedMinutes = minutes < 10 ? `0${minutes}` : minutes;
				return `${hours}:${formattedMinutes} ${ampm}`;
			}

			getLocation();
		};

		$scope.Init = function () {
			$scope.Privilege();
			$scope.InitializeLocation();
			$scope.Search_Form();
		};

		$scope.Privilege = function () {
			if (Global.Me().isEngineer || Global.Me().isLogistics) {
				Global.Alert("Sorry, you don't have privilege");
				$location.url("/dashboard");
			}
		};
	}
);
