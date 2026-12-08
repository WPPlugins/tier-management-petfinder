function isEmpty(value) {
  return (value == null || value == '' || value.length === 0);
}

function kwmPetfinderGenerateShortcode() {
  var shortcode = '[kwm-petfinder';

  shortcode += (' kategorie=' + jQuery('#shortcodeGeneratorCategory').val());

  if (!isEmpty(jQuery('#shortcodeGeneratorSpeciesPreFilter').val())) {
    shortcode += ' vorauswahl-spezies=' + jQuery('#shortcodeGeneratorSpeciesPreFilter').val();
  }

  if (!isEmpty(jQuery('#shortcodeGeneratorPlacePreFilter').val())) {
    shortcode += ' vorauswahl-aufenthaltsort=' + jQuery('#shortcodeGeneratorPlacePreFilter').val();
  }

  if (!isEmpty(jQuery('#shortcodeGeneratorIllnessPreFilter').val())) {
    shortcode += ' vorauswahl-krankheit=' + jQuery('#shortcodeGeneratorIllnessPreFilter').val();
  }

  if (!isEmpty(jQuery('#shortcodeGeneratorMediatedYearPreFilter').val())) {
    shortcode += ' vorauswahl-vermittlungsjahr=' + jQuery('#shortcodeGeneratorMediatedYearPreFilter').val();
  }

  if (!isEmpty(jQuery('#shortcodeGeneratorSexPreFilter').val())) {
    shortcode += ' vorauswahl-geschlecht=' + jQuery('#shortcodeGeneratorSexPreFilter').val();
  }

  if (jQuery('#shortcodeGeneratorFilterText').prop('checked')) {
    shortcode += ' filter-text=1';
  }

  if (jQuery('#shortcodeGeneratorFilterSpecies').prop('checked')) {
    shortcode += ' filter-tierart=1';
  }

  if (jQuery('#shortcodeGeneratorFilterSex').prop('checked')) {
    shortcode += ' filter-geschlecht=1';
  }

  if (jQuery('#shortcodeGeneratorFilterPlace').prop('checked')) {
    shortcode += ' filter-aufenthaltsort=1';
  }

  if (jQuery('#shortcodeGeneratorFilterAttributes').prop('checked')) {
    shortcode += ' filter-eigenschaften=1';
  }

  if (jQuery('#shortcodeGeneratorFilterCategory').prop('checked')) {
    shortcode += ' filter-kategorie=1';
  }

  if (jQuery('#shortcodeGeneratorRequestType').val().filter(function (value) { return !!value; }).length) {
    shortcode += (' kontakt=' + jQuery('#shortcodeGeneratorRequestType').val());
  }

  if (jQuery('#shortcodeGeneratorSponsorRequestType').val().filter(function (value) { return !!value; }).length) {
    shortcode += (' kontakt-patenschaft=' + jQuery('#shortcodeGeneratorSponsorRequestType').val());
  }

  shortcode += ' spalten=' + jQuery('#shortcodeGeneratorColCount').val();
  shortcode += ' pro-seite=' + jQuery('#shortcodeGeneratorPerPage').val();
  shortcode += ' listen-layout=' + jQuery('#shortcodeGeneratorListLayout').val();
  shortcode += ' detail-layout=' + jQuery('#shortcodeGeneratorDetailLayout').val();

  if (jQuery('#shortcodeGeneratorDetailLinkEnabled').prop('checked')) {
    shortcode += ' details=1';
  }

  if (jQuery('#shortcodeGeneratorRandomCompendium').prop('checked')) {
    shortcode += ' zufallsauszug=1';
  }

  if (jQuery('#shortcodeGeneratorShowForeignPets').prop('checked')) {
    shortcode += ' fremdvermittlungen=1';
  }

  shortcode += ']';
  jQuery('#shortcodeGeneratorResult').val(shortcode);
}

function kwmPetfinderAppendOptions(optionsArray, id, field) {
  if (optionsArray.length) {
    optionsArray.forEach(function (item, index) {
      jQuery(id).append('<option value="' + (item.id || item[field]) + '">' + item[field] + '</option>');
    });
  }
}

function kwmPetfinderEscapeHtml(value) {
  return String(value == null ? '' : value)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

function kwmPetfinderMediaUrl(path) {
  if (!path) {
    return '';
  }
  if (String(path).indexOf('http') === 0) {
    return path;
  }
  var base = window.kwmPetfinderServiceUrl || '';
  return base.replace(/\/$/, '') + path;
}

function kwmPetfinderFundraiserFormatDateTime(dateString) {
  if (!dateString) {
    return '';
  }
  var match = String(dateString).match(/^(\d{4})-(\d{2})-(\d{2})[ T](\d{2}):(\d{2})/);
  if (!match) {
    return kwmPetfinderFundraiserFormatDate(dateString);
  }
  return match[3] + '.' + match[2] + '.' + match[1] + ' ' + match[4] + ':' + match[5];
}

function kwmPetfinderFundraiserFormatDate(dateString) {
  const date = new Date(dateString);
  if (isNaN(date.getTime())) {
    return '';
  }
  const day = String(date.getDate()).padStart(2, '0');
  const month = String(date.getMonth() + 1).padStart(2, '0');
  const year = date.getFullYear();
  return day + '.' + month + '.' + year;
}

function kwmPetfinderFundraiserAttr(name, value) {
  value = String(value == null ? '' : value).trim();
  if (value === '') {
    return '';
  }
  return ' ' + name + '="' + value.replace(/["\[\]]/g, '') + '"';
}

function kwmPetfinderFundraiserGenerateShortcode() {
  var selected = document.querySelector('#fundraiser-table-body tr.is-selected');
  if (!selected) {
    return;
  }
  var idCell = selected.querySelector('.hidden');
  var id = idCell.textContent.trim();
  var shortcode = '[kwm-petfinder-fundraiser id="' + id + '"';
  shortcode += kwmPetfinderFundraiserAttr('number-columns', jQuery('#fundraiserShortcodeNumberColumns').val());
  shortcode += kwmPetfinderFundraiserAttr('number-columns-mobile', jQuery('#fundraiserShortcodeNumberColumnsMobile').val());
  shortcode += kwmPetfinderFundraiserAttr('number-columns-popup', jQuery('#fundraiserShortcodeNumberColumnsPopup').val());
  shortcode += kwmPetfinderFundraiserAttr('number-columns-popup-mobile', jQuery('#fundraiserShortcodeNumberColumnsPopupMobile').val());
  shortcode += kwmPetfinderFundraiserAttr('button-text', jQuery('#fundraiserShortcodeButtonText').val());
  shortcode += kwmPetfinderFundraiserAttr('draw-lines-color', jQuery('#fundraiserShortcodeDrawLinesColor').val());
  shortcode += kwmPetfinderFundraiserAttr('paging', jQuery('#fundraiserShortcodePaging').val());
  shortcode += kwmPetfinderFundraiserAttr('button-border-radius', jQuery('#fundraiserShortcodeButtonBorderRadius').val());
  shortcode += kwmPetfinderFundraiserAttr('image-border-radius', jQuery('#fundraiserShortcodeImageBorderRadius').val());
  shortcode += kwmPetfinderFundraiserAttr('image-size', jQuery('#fundraiserShortcodeImageSize').val());
  shortcode += kwmPetfinderFundraiserAttr('article-show-name', jQuery('#fundraiserShortcodeArticleShowName').val());
  shortcode += kwmPetfinderFundraiserAttr('animal-pic-width', jQuery('#fundraiserShortcodeAnimalPicWidth').val());
  shortcode += ']';
  jQuery('#fundraiserShortcodeGeneratorResult').val(shortcode);
}

function kwmPetfinderBindRowEvents() {
  document.querySelectorAll('#fundraiser-table-body tr').forEach(function (row) {
    row.addEventListener('click', function () {
      document.querySelectorAll('#fundraiser-table-body tr.is-selected').forEach(function (selectedRow) {
        selectedRow.classList.remove('is-selected');
      });
      row.classList.add('is-selected');
      kwmPetfinderFundraiserGenerateShortcode();
    });
    row.addEventListener('dblclick', function () {
      var id = row.querySelector('.hidden').textContent.trim();
      window.location.href = 'admin.php?page=kwm-petfinder-settings-fundraiser-details&id=' + encodeURIComponent(id);
    });
  });
}

function kwmPetfinderInitFundraiserTableSorting() {
  jQuery('#fundraiser-table').on('click', 'th.sortable', function (e) {
    e.preventDefault();

    var table = jQuery('#fundraiser-table');
    var tbody = table.find('tbody');
    var th = jQuery(this);
    var columnIndex = parseInt(th.data('col'), 10);
    var ascending = true;

    if (th.hasClass('sorted')) {
      ascending = th.hasClass('desc');
    }

    table.find('th.sortable').removeClass('sorted asc desc');
    th.addClass('sorted');
    th.addClass(ascending ? 'asc' : 'desc');

    var rows = tbody.find('tr').get();
    rows.sort(function (a, b) {
      var valA = jQuery(a).children('td').eq(columnIndex).attr('data-sort');
      var valB = jQuery(b).children('td').eq(columnIndex).attr('data-sort');

      if (valA !== undefined && valB !== undefined && !isNaN(valA) && !isNaN(valB)) {
        valA = parseFloat(valA);
        valB = parseFloat(valB);
        return ascending ? valA - valB : valB - valA;
      }

      return ascending
        ? String(valA).localeCompare(String(valB), 'de', { numeric: true })
        : String(valB).localeCompare(String(valA), 'de', { numeric: true });
    });

    jQuery.each(rows, function (_, row) {
      tbody.append(row);
    });
  });
}

function kwmPetfinderFundraiserShowAllResponse(apiResponse, id) {
  if (!apiResponse || !apiResponse.length) {
    jQuery(id).html('<p>Keine Spendenaktionen gefunden.</p>');
    jQuery('#fundraiser_hint').hide();
    return;
  }

  var html = [];
  html.push(
    '<table id="fundraiser-table" class="wp-list-table widefat fixed striped table-view-list">' +
    '<thead><tr>' +
    '<th class="hidden">ID</th>' +
    '<th class="manage-column sortable" data-col="1"><a href="#"><span>Name</span><span class="sorting-indicator"></span></a></th>' +
    '<th class="manage-column sortable" data-col="2"><a href="#"><span>Anweisungen</span><span class="sorting-indicator"></span></a></th>' +
    '<th class="manage-column sortable sorted desc" data-col="3"><a href="#"><span>Startdatum</span><span class="sorting-indicator"></span></a></th>' +
    '<th class="manage-column sortable" data-col="4"><a href="#"><span>Enddatum</span><span class="sorting-indicator"></span></a></th>' +
    '<th><span>Aktiv/Inaktiv</span></th>' +
    '<th class="fundraiser-list-image"><span>Bild</span></th>' +
    '<th class="manage-column sortable" data-col="7"><a href="#"><span>Erfolg</span><span class="sorting-indicator"></span></a></th>' +
    '</tr></thead><tbody id="fundraiser-table-body">'
  );

  apiResponse.sort(function (a, b) {
    return String(b.start_date).localeCompare(String(a.start_date));
  });

  apiResponse.forEach(function (item) {
    var now = new Date().toISOString().split('T')[0];
    var active = item.start_date <= now && item.end_date >= now;
    var success = parseFloat(item.success);
    if (isNaN(success)) {
      success = 0;
    }
    success = success.toFixed(2);
    var imageUrl = kwmPetfinderMediaUrl(item.image);
    var name = kwmPetfinderEscapeHtml(item.name);
    var instructions = kwmPetfinderEscapeHtml(item.instructions);

    html.push(
      '<tr>' +
      '<td class="hidden">' + kwmPetfinderEscapeHtml(item.id) + '</td>' +
      '<td data-sort="' + name + '">' + name + '</td>' +
      '<td data-sort="' + instructions + '">' + instructions + '</td>' +
      '<td data-sort="' + kwmPetfinderEscapeHtml(item.start_date) + '">' + kwmPetfinderFundraiserFormatDate(item.start_date) + '</td>' +
      '<td data-sort="' + kwmPetfinderEscapeHtml(item.end_date) + '">' + kwmPetfinderFundraiserFormatDate(item.end_date) + '</td>' +
      '<td style="text-align:center;"><strong style="color:' + (active ? 'green' : 'red') + '">' + (active ? 'aktiv' : 'inaktiv') + '</strong></td>' +
      '<td class="fundraiser-list-image">' + (imageUrl ? '<img src="' + kwmPetfinderEscapeHtml(imageUrl) + '" alt="' + name + '">' : '') + '</td>' +
      '<td data-sort="' + success + '"><div class="fundraiser-success-bar"><div class="fundraiser-success-bar-fill" style="width:' + success + '%;"></div></div><div style="text-align:center;">' + success + ' %</div></td>' +
      '</tr>'
    );
  });

  html.push('</tbody></table>');
  jQuery(id).html(html.join(''));
  jQuery('#fundraiser_hint').hide();
  kwmPetfinderBindRowEvents();
  kwmPetfinderInitFundraiserTableSorting();
}

function kwmPetfinderFundraiserShowDetailsResponse(apiResponse, id) {
  jQuery('#fundraiser_details_hint').hide();

  if (!apiResponse || !apiResponse.length) {
    jQuery(id).html('<div class="notice notice-info inline"><p>Keine Artikel gefunden.</p></div>');
    return;
  }

  var result = '<table id="fundraiser-details" class="wp-list-table widefat fixed striped table-view-list"><thead><tr>';
  result += '<th scope="col" class="manage-column column-primary">Tier</th>';
  result += '<th scope="col" class="manage-column">Artikel</th>';
  result += '<th scope="col" class="manage-column">Wert</th>';
  result += '<th scope="col" class="manage-column">Erhalten</th>';
  result += '<th scope="col" class="manage-column">E-Mail des Spenders</th>';
  result += '<th scope="col" class="manage-column">Übermittelt</th>';
  result += '<th scope="col" class="manage-column">Nachricht</th>';
  result += '</tr></thead><tbody id="fundraiser-details-body">';

  apiResponse.forEach(function (item) {
    var speciesCell = '';
    if (item.parent_id == null) {
      var speciesUrl = kwmPetfinderMediaUrl(item.species_pic);
      var species = kwmPetfinderEscapeHtml(item.species);
      speciesCell = (speciesUrl ? '<img src="' + kwmPetfinderEscapeHtml(speciesUrl) + '" alt="" style="width:60px;height:auto;vertical-align:middle;margin-right:8px;">' : '') + species;
    }
    var productUrl = kwmPetfinderMediaUrl(item.article_pic);
    var product = kwmPetfinderEscapeHtml(item.product);
    var productCell = '<div class="fundraiser-detail-article">'
      + (productUrl ? '<img src="' + kwmPetfinderEscapeHtml(productUrl) + '" alt="" style="width:60px;height:auto;display:block;margin:0 auto;">' : '')
      + (product ? '<div class="fundraiser-detail-article-name">' + product + '</div>' : '')
      + '</div>';
    var received = item.received == 1
      ? '<span class="dashicons dashicons-yes" aria-label="erhalten"></span>'
      : '<span class="dashicons dashicons-minus" aria-label="offen"></span>';

    result += '<tr>';
    result += '<td class="column-primary" data-colname="Tier">' + speciesCell + '</td>';
    result += '<td data-colname="Artikel">' + productCell + '</td>';
    result += '<td data-colname="Wert">' + kwmPetfinderEscapeHtml(item.price) + '</td>';
    result += '<td data-colname="Erhalten">' + received + '</td>';
    result += '<td data-colname="E-Mail des Spenders">' + kwmPetfinderEscapeHtml(item.buyer_email || item.kaeufer_email) + '</td>';
    result += '<td data-colname="Übermittelt">' + kwmPetfinderEscapeHtml(kwmPetfinderFundraiserFormatDateTime(item.purchased_at || item.datum_kauf)) + '</td>';
    result += '<td data-colname="Nachricht">' + kwmPetfinderEscapeHtml(item.greeting_message || item.grussnachricht) + '</td>';
    result += '</tr>';
  });

  result += '</tbody></table>';
  jQuery(id).html(result);
}

jQuery(document).ready(function ($) {
  var page = new URLSearchParams(window.location.search).get('page');

  if (page === 'kwm-petfinder-settings-fundraiser' && window.kwmPetfinderApiEndpoint) {
    jQuery.ajax({
      url: window.kwmPetfinderApiEndpoint + '/fundraiser',
      method: 'GET',
      dataType: 'json'
    }).done(function (response) {
      kwmPetfinderFundraiserShowAllResponse(response, '#fundraiserShowAll');
    }).fail(function () {
      jQuery('#fundraiserShowAll').append('Konnte nicht geladen werden');
    });
    return;
  }

  if (page === 'kwm-petfinder-settings-fundraiser-details' && window.kwmPetfinderApiEndpoint) {
    var detailId = jQuery('#fundraiserShowDetails').data('id');
    jQuery.ajax({
      url: window.kwmPetfinderApiEndpoint + '/fundraiser',
      method: 'GET',
      dataType: 'json'
    }).done(function (response) {
      var action = null;
      (response || []).forEach(function (item) {
        if (String(item.id) === String(detailId)) {
          action = item;
        }
      });
      if (action && action.name) {
        jQuery('#fundraiser-details-title').text(action.name);
      }
    });
    jQuery.ajax({
      url: window.kwmPetfinderApiEndpoint + '/fundraiser?id=' + encodeURIComponent(detailId),
      method: 'GET',
      dataType: 'json'
    }).done(function (response) {
      kwmPetfinderFundraiserShowDetailsResponse(response, '#fundraiserShowDetails');
    }).fail(function () {
      jQuery('#fundraiser_details_hint').hide();
      jQuery('#fundraiserShowDetails').html('<div class="notice notice-error inline"><p>Konnte nicht geladen werden.</p></div>');
    });
    return;
  }

  if (window.kwmPetfinderApiEndpoint) {
    jQuery.ajax({
      url: window.kwmPetfinderApiEndpoint + '/species',
      dataType: 'json'
    }).then(function (response) {
      kwmPetfinderAppendOptions(response, '#shortcodeGeneratorSpeciesPreFilter', 'Art');
      kwmPetfinderGenerateShortcode();
    }).fail(function (error) {
      jQuery('#shortcodeGeneratorSpeciesPreFilter').append('Konnte Optionen nicht laden');
    });

    jQuery.ajax({
      url: window.kwmPetfinderApiEndpoint + '/sex',
      dataType: 'json'
    }).then(function (response) {
      kwmPetfinderAppendOptions(response, '#shortcodeGeneratorSexPreFilter', 'Sex');
      kwmPetfinderGenerateShortcode();
    }).fail(function (error) {
      jQuery('#shortcodeGeneratorSexPreFilter').append('Konnte Optionen nicht laden');
    });

    jQuery.ajax({
      url: window.kwmPetfinderApiEndpoint + '/place',
      dataType: 'json'
    }).then(function (response) {
      kwmPetfinderAppendOptions(response, '#shortcodeGeneratorPlacePreFilter', 'Ort');
      kwmPetfinderGenerateShortcode();
    }).fail(function (error) {
      jQuery('#shortcodeGeneratorPlacePreFilter').append('Konnte Optionen nicht laden');
    });

    jQuery.ajax({
      url: window.kwmPetfinderApiEndpoint + '/illness',
      dataType: 'json'
    }).then(function (response) {
      kwmPetfinderAppendOptions(response, '#shortcodeGeneratorIllnessPreFilter', 'Name');
      kwmPetfinderGenerateShortcode();
    }).fail(function (error) {
      jQuery('#shortcodeGeneratorIllnessPreFilter').append('Konnte Optionen nicht laden');
    });

    jQuery.ajax({
      url: window.kwmPetfinderApiEndpoint + '/mediated-year',
      dataType: 'json'
    }).then(function (response) {
      kwmPetfinderAppendOptions(response, '#shortcodeGeneratorMediatedYearPreFilter', 'Year');
      kwmPetfinderGenerateShortcode();
    }).fail(function (error) {
      jQuery('#shortcodeGeneratorMediatedYearPreFilter').append('Konnte Optionen nicht laden');
    });
  }

  jQuery('#section-visiblity-settings tbody').sortable({
    items: 'tr:not(.unsortable)',
    connectWith: jQuery('#section-visiblity-settings-right tbody'),
    update: function (event, ui) {
      var sections = jQuery.map(jQuery('#section-visiblity-settings tbody').find('tr'), function (row) {
        return jQuery(row).find('span.section-name').text().trim()
      }).filter(section => !!section).join();

      ui.item.parents('fieldset').find('input[name="kw_pefinder_field_visibility_section_order"]').val(sections);
    }
  });

  jQuery('#section-visiblity-settings-right tbody').sortable({
    items: 'tr:not(.unsortable)',
    connectWith: jQuery('#section-visiblity-settings tbody'),
    update: function (event, ui) {
      var sections = jQuery.map(jQuery('#section-visiblity-settings-right tbody').find('tr'), function (row) {
        return jQuery(row).find('span.section-name').text().trim()
      }).filter(section => !!section).join();

      ui.item.parents('fieldset').find('input[name="kw_pefinder_field_visibility_section_order_right"]').val(sections);
    }
  });
});
