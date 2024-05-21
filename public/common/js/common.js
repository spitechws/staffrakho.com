function getCity(state_id, city_id) {
    let city = $("#" + city_id);
    $.ajax({
        url: BASE_URL + "ajax/get-city",
        type: "GET",
        data: { state_id: state_id },
        dataType: "json",
        success: function (response) {
            city.empty();
            city.append("<option>-Select-</option>");
            $.each(response.data, function (index, value) {
                city.append(
                    '<option value="' +
                        value.id +
                        '">' +
                        value.city_name +
                        "</option>"
                );
            });
        },
        error: function (error) {
            console.log("URL:" + BASE_URL);
            console.log("Error fetching data:", error.statusText);
        },
    });
}

function getSubCategory(category_id, sub_category_id) {
    let subCategory = $("#" + sub_category_id);
    $.ajax({
        url: BASE_URL + "ajax/get-sub-category",
        type: "GET",
        data: { category_id: category_id },
        dataType: "json",
        success: function (response) {
            subCategory.empty();
            subCategory.append("<option value=''>-Select-</option>");
            $.each(response.data, function (index, value) {
                subCategory.append(
                    '<option value="' +
                        value.id +
                        '">' +
                        value.name +
                        "</option>"
                );
            });
        },
        error: function (error) {
            console.log("URL:" + BASE_URL);
            console.log("Error fetching data:", error.statusText);
        },
    });
}

function applyJob(job_id, message_showing_id) {
    let csrfToken = $('meta[name="csrf-token"]').attr("content");
    $.ajax({
        url: BASE_URL + "job-apply/" + job_id,
        type: "POST",
        data: { _token: csrfToken },
        dataType: "json",
        success: function (response) {
            $("#" + message_showing_id).html(response.message);
        },
        error: function (error) {
            $("#" + message_showing_id).html(error.statusText);
        },
    });
}
