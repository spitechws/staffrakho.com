function getCity(state_id, city_id)
{
    $.ajax({
        url: BASE_URL + 'ajax/get-city',
        type: 'GET',
        data: { state_id: state_id },
        dataType: 'json',
        success: function (response)
        {
            $('#' + city_id).empty();
            $.each(response.data, function (index, value)
            {
                $('#' + city_id).append('<option value="' + value.id + '">' + value.city_name + '</option>');
            });
        },
        error: function (error)
        {
            console.log("URL:" + BASE_URL);
            console.log('Error fetching data:', error.statusText);
        }
    });
}
