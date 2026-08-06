'use strict';

jQuery(document).ready(function($) {
    const $form = $('#form');
    const $submitBtn = $form.find('button[type="submit"]');
    const $responseMsg = $('#response-message');

    $form.on('submit', function (e) {
        e.preventDefault();

        $responseMsg.addClass('hidden').removeClass('bg-green-100 text-green-800 bg-red-100 text-red-800').empty();

        const originalBtnText = $submitBtn.text();
        $submitBtn
            .prop('disabled', true)
            .text('Sending...')
            .addClass('opacity-50 cursor-not-allowed');

        const formDataArray = $form.serializeArray();
        const data = {};
        $.each(formDataArray, function (_, field) {
            data[field.name] = field.value;
        });

        $.ajax({
            url: 'api.php?action=addlead',
            type: 'POST',
            contentType: 'application/json',
            dataType: 'json',
            data: JSON.stringify(data),
            success: function (result) {
                $responseMsg.removeClass('hidden');

                if (result.status === true || result.status === "true") {
                    $responseMsg
                        .addClass('bg-green-100 text-green-800')
                        .html(`<strong>Success!</strong> Lead Added! ID: <strong>${result.id}</strong>`);

                    $form[0].reset();
                } else {
                    $responseMsg
                        .addClass('bg-red-100 text-red-800')
                        .html(`<strong>Error CRM:</strong> ${result.error || 'Undefined error'}`);
                }
            },
            error: function (xhr) {
                let errorText = 'Network or server error while submitting form.';
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    errorText = xhr.responseJSON.error;
                }
                $responseMsg
                    .removeClass('hidden')
                    .addClass('bg-red-100 text-red-800')
                    .text(errorText);
            },
            complete: function () {
                $submitBtn
                    .prop('disabled', false)
                    .text(originalBtnText)
                    .removeClass('opacity-50 cursor-not-allowed');
            }
        });
    });
});