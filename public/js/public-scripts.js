$ = jQuery;

function aslInitGmapAutocomplete(inputId, latFieldId, lngFieldId) {
  if (typeof google === "undefined" || !google.maps || !google.maps.places) {
    console.error("Google Maps Places library not loaded.");
    return;
  }

  var input = document.getElementById(inputId);
  if (!input) {
    console.error("Input field not found: " + inputId);
    return;
  }

  var autocomplete = new google.maps.places.Autocomplete(input, {
    types: ["geocode"],
  });

  autocomplete.addListener("place_changed", function () {
    var place = autocomplete.getPlace();
    if (!place.geometry || !place.geometry.location) {
      console.error("No details available for input: " + input.value);
      return;
    }

    var lat = place.geometry.location.lat();
    var lng = place.geometry.location.lng();

    var latField = document.getElementById(latFieldId);
    var lngField = document.getElementById(lngFieldId);

    if (latField) latField.value = lat;
    if (lngField) lngField.value = lng;
  });
}

function aslStoreDetails(id) {
  document.getElementById("asl-details-content").innerHTML = "Loading...";
  document.getElementById("asl-details").classList.add("active");
  fetch(aslLocal.ajax_url + "?action=asl_get_store&id=" + id, {
    method: "GET",
    credentials: "same-origin",
  })
    .then((response) => response.text())
    .then((html) => {
      document.getElementById("asl-details-content").innerHTML = html;
    });
}

function initASLMap() {
  const mapDiv = document.getElementById("asl-map");
  if (!mapDiv) return;

  const coordsData = mapDiv.getAttribute("data-coords");
  const markerIcon = mapDiv.getAttribute("data-marker-icon");
  if (!coordsData) return;

  const coords = JSON.parse(coordsData);
  if (!coords.length) return;

  // Center map on first marker
  const map = new google.maps.Map(mapDiv, {
    zoom: 12,
    center: { lat: coords[0].lat, lng: coords[0].lng },
  });

  // Add markers
  coords.forEach(function (store) {
    const marker = new google.maps.Marker({
      position: { lat: store.lat, lng: store.lng },
      map: map,
      title: store.title,
      icon: markerIcon
        ? { url: markerIcon, scaledSize: new google.maps.Size(60, 60) }
        : null,
    });

    marker.addListener("click", function () {
      // AJAX call to get details
      aslStoreDetails(store.id);
    });
  });
}

$(document).ready(function () {
  aslInitGmapAutocomplete("asl-search-input", "asl-lat", "asl-lng");
  initASLMap();

  $(document)
    .on("click", ".asl-search-btn", function (e) {
      e.preventDefault();
      $(".asl-stores").html("Loading...");
      var lat = $("#asl-lat").val();
      var lng = $("#asl-lng").val();

      $.ajax({
        url: aslLocal.ajax_url,
        type: "POST",
        data: {
          action: "asl_search_stores",
          lat: lat,
          lng: lng,
        },
        success: function (response) {
          $(".asl-stores").html(response);
        },
        error: function (err) {
          console.error(err.responseText);
        },
      });
    })
    .on("click", ".close-details", function () {
      $("#asl-details").removeClass("active");
    })
    .on("click", ".asl-view-more", function () {
      aslStoreDetails($(this).data("id"));
    })
    .on("change", '[name="asl_facilities[]"]', function () {
      let selected = $("input[name='asl_facilities[]']:checked")
        .map(function () {
          return $(this).val();
        })
        .get();

      // If no facilities selected, show all
      if (selected.length === 0) {
        $(".asl-single-store").show();
        return;
      }

      // Loop through each store
      $(".asl-single-store").each(function () {
        let facilities = $(this).data("facility").toString().split(","); // store facilities

        // Check if ANY selected facility matches store's facilities
        let match = selected.some(function (id) {
          return facilities.includes(id);
        });

        if (match) {
          $(this).show();
        } else {
          $(this).hide();
        }
      });
    })
    .on("click", ".asl-mobile-button", function () {
      if ($(window).width() < 768) {
        $(".asl-sidebar").toggleClass("active");
      }
    });
});
