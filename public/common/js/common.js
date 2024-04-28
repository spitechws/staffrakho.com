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
            subCategory.append("<option>-Select-</option>");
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
