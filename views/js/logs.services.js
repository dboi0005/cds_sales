
app.factory('LogServices',function ($http, $window, Global ) {
    
    var listVisitType = [];
    var isNotificationOn = false;
  

    return{
        New: function(SOURCE, REFID, LOGBY, STATUS, DESC ){

            if( DESC == undefined ) DESC = '';

            return $http.post(Global.BaseUrl('firebase/submit-log-form'),{
                SOURCE: SOURCE,
                REFID: REFID,
                LOGBY: LOGBY,
                STATUS: STATUS,
                DESC: DESC
            }, Global.AjaxConfig()).then(function(response){  
                return true;
            }, function(err){
                Global.Alert(err);
                return false;
            })
        },
        Is_Noti_Status: function(){
            return isNotificationOn;
        },

        Request_Notification: function(isRefresh){

            Notification.requestPermission()
            .then(permission => {
                Global.Toast('Notification '+permission);

                if (permission === "granted") {
                    isNotificationOn = true;
                    
                    if( isRefresh){
                        $window.location.reload();
                    }
                }
                else{
                    isNotificationOn = false;
                }
            })
		},

		_geolocationEnabled: localStorage.getItem('geo_enabled') === 'true',

		Toggle_Geolocation: function () {
			this._geolocationEnabled = !this._geolocationEnabled;
			localStorage.setItem('geo_enabled', this._geolocationEnabled);

			if (this._geolocationEnabled) {
				navigator.permissions.query({ name: 'geolocation' }).then((permission) => {
					if (permission.state === 'granted') {
						navigator.geolocation.getCurrentPosition(
							() => Global.Toast('Geolocation enabled.'),
							(error) => Global.Toast(error.message)
						);
					} else if (permission.state === 'prompt') {
						navigator.geolocation.getCurrentPosition(
							() => Global.Toast('Geolocation enabled.'),
							(error) => Global.Toast(error.message)
						);
					} else {
						Global.Toast('Geolocation permission is blocked. Please enable it in your browser settings.');
					}
				});
			} else {
				Global.Toast('Geolocation disabled.');
			}

			return this._geolocationEnabled;
		},

		Notify: function(TITLE, SOURCE, REFID, STATUS, SENDERID, RECEIVERLEVEL ){

            return $http.post(Global.BaseUrl('firebase/notify'),{
                TITLE: TITLE,
                SOURCE: SOURCE,
                REFID: REFID,
                STATUS: STATUS,
                SENDERID: SENDERID,
                RECEIVERLEVEL: RECEIVERLEVEL
            }, Global.AjaxConfig()).then(function(response){      

                return true;
            }, function(err){
                Global.Alert(err);
                return false;
            })
        }
    }
})
