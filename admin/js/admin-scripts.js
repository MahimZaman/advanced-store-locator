$ = jQuery;

function initASLAutocomplete() {
  var input = document.getElementById("asl_street");
  if (!input) return;

  var autocomplete = new google.maps.places.Autocomplete(input, {
    types: ["geocode"],
  });
  autocomplete.addListener("place_changed", function () {
    var place = autocomplete.getPlace();
    if (!place.address_components) return;

    var city = "";
    var country = "";

    place.address_components.forEach(function (component) {
      if (component.types.includes("locality")) {
        city = component.long_name;
      }
      if (component.types.includes("country")) {
        country = component.long_name;
      }
    });

    if (city) document.getElementById("asl_city").value = city;
    if (country) document.getElementById("asl_country").value = country;

    if (place.geometry) {
      document.getElementById("asl_lat").value = place.geometry.location.lat();
      document.getElementById("asl_lng").value = place.geometry.location.lng();
      console.log(place.geometry.location.lat());
      console.log(place.geometry.location.lng());
    }
  });
}

function aslMapMarkerUploader() {
  var frame;
  $("#asl_store_logo_btn").on("click", function (e) {
    e.preventDefault();
    if (frame) {
      frame.open();
      return;
    }

    frame = wp.media({
      title: "Select or Upload Logo",
      button: { text: "Use this image" },
      multiple: false,
    });

    frame.on("select", function () {
      var attachment = frame.state().get("selection").first().toJSON();
      $("#asl_store_logo").val(attachment.url);
      $("#asl_store_logo_preview").attr("src", attachment.url).show();
      $("#asl_store_logo_remove").show();
    });

    frame.open();
  });

  $("#asl_store_logo_remove").on("click", function (e) {
    e.preventDefault();
    $("#asl_store_logo").val("");
    $("#asl_store_logo_preview").hide();
    $(this).hide();
  });
}

$(document).ready(function () {
  initASLAutocomplete();
  aslMapMarkerUploader();
});
