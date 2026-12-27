/**
 * RETECHNOX INTERNSHIP REGISTRATION - GOOGLE APPS SCRIPT BACKEND
 * Handles Google Sheets storage (Master + Topic-wise files + Online/Offline/Batch 1/Batch 2 tabs)
 * and private Google Drive payment screenshot storage.
 *
 * SETUP INSTRUCTIONS:
 * 1. Open https://script.google.com and create a New Project ("Retechnox Internship Sync").
 * 2. Paste this entire file into Code.gs, replacing the existing content.
 * 3. Copy the "GAS Secret Token" from your Website Admin -> Internship Management -> Settings,
 *    and paste it into SECRET_TOKEN below.
 * 4. Click Deploy -> New deployment -> Type: Web app
 *    - Execute as: Me (your Google account)
 *    - Who has access: Anyone
 * 5. Authorize Drive & Sheets permissions, copy the Web App URL (.../exec),
 *    and paste it into Website Admin -> Internship Management -> Settings.
 */

const SECRET_TOKEN = 'PASTE_YOUR_ADMIN_SECRET_HERE';
const ROOT_FOLDER_NAME = 'Retechnox Internship Data';
const MASTER_SHEET_NAME = 'Retechnox Master Registrations';
const SCREENSHOT_FOLDER_NAME = 'Payment Screenshots';
const TOPIC_SHEETS_FOLDER_NAME = 'Topic Wise Excel Sheets';
const SUMMER_PREREG_SHEET_NAME = 'Summer Internship Pre Reg';
const SUMMER_PREREG_HEADERS = [
  'Pre-Reg ID',
  'Timestamp (IST)',
  'Application Role',
  'Student Name',
  'College Name',
  'Contact Number',
  'Selected Topics',
  'Friends / Group Size',
  'Mode',
  'Location / Online Type',
  'Preferred Month',
  'Program Duration',
  'Notes'
];

const HEADERS = [
  'Registration ID',
  'Timestamp (IST)',
  'Student Name',
  'College Name',
  'WhatsApp Number',
  'Semester',
  'Transaction ID',
  'Branch',
  'Mode',
  'Topic',
  'Selected Dates',
  'Package',
  'Team Size',
  'Offline Batch',
  'Fee Per Student (INR)',
  'Total Payable (INR)',
  'Email Address',
  'Screenshot URL'
];

function jsonOut(obj) {
  return ContentService
    .createTextOutput(JSON.stringify(obj))
    .setMimeType(ContentService.MimeType.JSON);
}

function doGet(e) {
  try {
    const params = (e && e.parameter) ? e.parameter : {};
    if (!verifySecret(params.secret)) {
      return jsonOut({ ok: false, error: 'Unauthorized: Secret token mismatch.' });
    }

    const action = params.action || 'ping';
    const isTuitionScope = String(params.scope || '').toLowerCase() === 'tuition';
    if (action === 'ping') {
      const ctx = ensureDriveContext();
      const folder = isTuitionScope ? ensureTuitionDecJanFolder() : ctx.topicFolder;
      if (isTuitionScope) {
        ensureTuitionSectionSheet(folder, 's1');
        ensureTuitionSectionSheet(folder, 's2');
      }
      return jsonOut({
        ok: true,
        message: 'Connected to Google Drive & Sheets successfully.',
        masterSheetUrl: ctx.masterSs.getUrl(),
        tabs: getTabGids(ctx.masterSs),
        driveSheets: listTopicSheetsInFolder(folder)
      });
    }

    if (action === 'list_drive_sheets') {
      const ctx = ensureDriveContext();
      const folder = isTuitionScope ? ensureTuitionDecJanFolder() : ctx.topicFolder;
      if (isTuitionScope) {
        ensureTuitionSectionSheet(folder, 's1');
        ensureTuitionSectionSheet(folder, 's2');
      }
      return jsonOut({
        ok: true,
        masterSheetUrl: ctx.masterSs.getUrl(),
        tabs: getTabGids(ctx.masterSs),
        driveSheets: listTopicSheetsInFolder(folder)
      });
    }

    if (action === 'init_summer_prereg_sheet') {
      const ctx = ensureDriveContext();
      const sprInfo = ensureSummerPreRegSpreadsheet(ctx.rootFolder);
      return jsonOut({
        ok: true,
        sheetName: sprInfo.name,
        sheetId: sprInfo.id,
        sheetUrl: sprInfo.url
      });
    }

    if (action === 'list') {
      const ctx = ensureDriveContext();
      const allSheet = ensureTab(ctx.masterSs, 'All Registrations', HEADERS);
      const values = allSheet.getDataRange().getValues();
      if (values.length <= 1) {
        return jsonOut({ ok: true, rows: [], total: 0, masterSheetUrl: ctx.masterSs.getUrl(), tabs: getTabGids(ctx.masterSs) });
      }

      const modeFilter = String(params.mode || '').toLowerCase().trim();
      const topicFilter = String(params.topic || '').toLowerCase().trim();
      const batchFilter = String(params.batch || '').toLowerCase().trim();
      const statusFilter = String(params.status || '').toLowerCase().trim();
      const dateFilter = String(params.dates || '').toLowerCase().trim();
      const search = String(params.search || '').toLowerCase().trim();

      const headerRow = values[0].map(function (h) { return String(h || '').trim(); });
      const colIdx = function (name, fallback) {
        const i = headerRow.indexOf(name);
        return i !== -1 ? i : fallback;
      };
      const results = [];
      // Iterate newest first
      for (let i = values.length - 1; i >= 1; i--) {
        const r = values[i];
        const getVal = function (name, fallback, defVal) {
          const idx = colIdx(name, fallback);
          if (idx === -1 || idx >= r.length) return defVal || '';
          return String(r[idx] !== undefined && r[idx] !== null ? r[idx] : (defVal || ''));
        };
        const rowObj = {
          reg_id: getVal('Registration ID', 0, ''),
          timestamp: getVal('Timestamp (IST)', 1, ''),
          student_name: getVal('Student Name', 2, ''),
          college_name: getVal('College Name', 3, ''),
          whatsapp_number: getVal('WhatsApp Number', 4, ''),
          semester: getVal('Semester', 5, ''),
          transaction_id: getVal('Transaction ID', 6, ''),
          branch: getVal('Branch', 7, ''),
          mode: getVal('Mode', 8, ''),
          topic_name: getVal('Topic', 9, ''),
          selected_dates: getVal('Selected Dates', 10, ''),
          package_label: getVal('Package', 11, ''),
          team_size: getVal('Team Size', 12, ''),
          offline_batch: getVal('Offline Batch', 13, ''),
          fee_per_student: getVal('Fee Per Student (INR)', 14, ''),
          total_payable: getVal('Total Payable (INR)', 15, ''),
          email: getVal('Email Address', 16, ''),
          screenshot_url: getVal('Screenshot URL', 17, ''),
          insta_discount: getVal('Insta Rs.40 Discount', -1, ''),
          referral_code: getVal('Referral Code', -1, ''),
          comments: getVal('Comments', -1, ''),
          group_enquiry: getVal('Group Enquiry Details', -1, ''),
          status: getVal('Status', -1, 'Pending Verification'),
          team_members_details: getVal('Team Members (Names & Colleges for Certificate & Class Access)', -1, ''),
          team_name: getVal('Team Name', -1, ''),
          team_role: getVal('Team / Group ID & Role', -1, '')
        };

        if (modeFilter && rowObj.mode.toLowerCase() !== modeFilter) continue;
        if (topicFilter && rowObj.topic_name.toLowerCase() !== topicFilter) continue;
        if (batchFilter && rowObj.offline_batch.toLowerCase() !== batchFilter) continue;
        if (statusFilter && rowObj.status.toLowerCase() !== statusFilter) continue;
        if (dateFilter && rowObj.selected_dates.toLowerCase().indexOf(dateFilter) === -1) continue;
        if (search) {
          const hay = (rowObj.reg_id + ' ' + rowObj.student_name + ' ' + rowObj.whatsapp_number + ' ' + rowObj.email + ' ' + rowObj.transaction_id).toLowerCase();
          if (hay.indexOf(search) === -1) continue;
        }
        results.push(rowObj);
        if (results.length >= 250) break;
      }

      return jsonOut({
        ok: true,
        rows: results,
        total: results.length,
        masterSheetUrl: ctx.masterSs.getUrl(),
        tabs: getTabGids(ctx.masterSs)
      });
    }

    return jsonOut({ ok: false, error: 'Unsupported action: ' + action });
  } catch (err) {
    return jsonOut({ ok: false, error: err && err.message ? err.message : String(err) });
  }
}

function doPost(e) {
  const lock = LockService.getScriptLock();
  try {
    lock.waitLock(20000);
    const body = JSON.parse((e && e.postData && e.postData.contents) ? e.postData.contents : '{}');

    if (!verifySecret(body.secret)) {
      return jsonOut({ ok: false, error: 'Unauthorized: Secret token mismatch.' });
    }

    const action = body.action || 'submit_registration';
    const ctx = ensureDriveContext();

    if (action === 'update_status') {
      const regId = String(body.reg_id || '').trim();
      const newStatus = String(body.status || 'Verified').trim();
      const topicName = String(body.topic_name || '').trim();
      if (!regId) return jsonOut({ ok: false, error: 'Missing reg_id' });

      const tabNames = ['All Registrations', 'Online', 'Offline', 'Batch 1', 'Batch 2'];
      tabNames.forEach(function (name) {
        const sh = ctx.masterSs.getSheetByName(name);
        if (sh) updateStatusInSheet(sh, regId, newStatus);
      });

      if (topicName) {
        const topicFile = findTopicFileMatch(ctx.topicFolder, topicName);
        if (topicFile) {
          const topicSs = SpreadsheetApp.openById(topicFile.getId());
          updateStatusInSheet(topicSs.getSheets()[0], regId, newStatus);
        }
      }
      return jsonOut({ ok: true, reg_id: regId, status: newStatus });
    }

    if (action === 'init_all_topic_sheets') {
      ['All Registrations', 'Online', 'Offline', 'Batch 1', 'Batch 2', 'Group Enquiries'].forEach(function (tabName) {
        ensureTab(ctx.masterSs, tabName, HEADERS);
      });
      if (String(body.scope || '').toLowerCase() === 'tuition') {
        const tutFolder = ensureTuitionDecJanFolder();
        ensureTuitionSectionSheet(tutFolder, 's1');
        ensureTuitionSectionSheet(tutFolder, 's2');
        return jsonOut({
          ok: true,
          masterSheetUrl: ctx.masterSs.getUrl(),
          tabs: getTabGids(ctx.masterSs),
          driveSheets: listTopicSheetsInFolder(tutFolder)
        });
      }
      const list = Array.isArray(body.topics) ? body.topics : [];
      list.forEach(function (item) {
        if (!item || !item.topic_name) return;
        const tInfo = ensureTopicSpreadsheet(ctx.topicFolder, String(item.topic_name), String(item.dates || ''), '');
        const tSs = SpreadsheetApp.openById(tInfo.id);
        ensureTab(tSs, 'Registrations', HEADERS);
      });
      return jsonOut({
        ok: true,
        masterSheetUrl: ctx.masterSs.getUrl(),
        tabs: getTabGids(ctx.masterSs),
        driveSheets: listTopicSheetsInFolder(ctx.topicFolder)
      });
    }

    if (action === 'submit_registration') {
      const reg = body.registration || {};
      const regId = String(reg.reg_id || '').trim();
      if (!regId) return jsonOut({ ok: false, error: 'Missing registration ID.' });

      const allSheet = ensureTab(ctx.masterSs, 'All Registrations', HEADERS);
      // Duplicate guard on Google Sheet side
      if (hasRegId(allSheet, regId)) {
        const topicSsInfo = ensureTopicSpreadsheet(ctx.topicFolder, reg.topic_name || 'General', reg.selected_dates || '', reg.submitted_at || '');
        const gids = getTabGids(ctx.masterSs);
        return jsonOut({
          ok: true,
          duplicate: true,
          reg_id: regId,
          topicSheetName: topicSsInfo.name,
          topicSheetId: topicSsInfo.id,
          topicSheetUrl: topicSsInfo.url,
          masterSheetUrl: ctx.masterSs.getUrl(),
          onlineGid: gids.onlineGid,
          offlineGid: gids.offlineGid,
          batch1Gid: gids.batch1Gid,
          batch2Gid: gids.batch2Gid
        });
      }

      // 1. Save Payment Screenshot privately in Google Drive (never on Render)
      let screenshotUrl = '';
      if (reg.screenshot_base64 && String(reg.screenshot_base64).indexOf('data:image/') === 0) {
        screenshotUrl = saveScreenshotToDrive(ctx.screenshotFolder, regId, reg.student_name || 'Student', reg.screenshot_base64);
      }

      // 2. Build one row per student so every team member appears in Excel with Name, College, Topic & Team link
      const teamSizeNum = Math.max(1, Number(reg.team_size || 1));
      const membersArr = (Array.isArray(reg.team_members) && reg.team_members.length > 0)
        ? reg.team_members
        : [{ name: String(reg.student_name || ''), college: String(reg.college_name || '') }];
      const teamNameStr = String(reg.team_name || (teamSizeNum >= 2 ? (String(reg.student_name || 'Lead') + ' Team') : 'Individual'));
      const leadNameStr = String(reg.student_name || '');
      const tsStr = String(reg.submitted_at || Utilities.formatDate(new Date(), 'Asia/Kolkata', 'yyyy-MM-dd HH:mm:ss'));

      const isTuitionReg = Boolean(reg.is_tuition) || regId.indexOf('RTX-TUT-') === 0;
      const rowMapsToAppend = [];
      const s1RowMaps = [];
      const s2RowMaps = [];

      if (isTuitionReg) {
        const tItems = (Array.isArray(reg.topic_items) && reg.topic_items.length > 0)
          ? reg.topic_items
          : ((Array.isArray(reg.topic_names) && reg.topic_names.length > 0)
              ? reg.topic_names.map(function (tn) { return { topic_name: String(tn || ''), dates: String(reg.selected_dates || ''), package_label: String(reg.package_label || ''), section: '' }; })
              : [{ topic_name: String(reg.topic_name || 'General'), dates: String(reg.selected_dates || ''), package_label: String(reg.package_label || ''), section: '' }]);

        membersArr.forEach(function (m, idx) {
          const isLead = idx === 0;
          const memberNum = idx + 1;
          const subRegId = isLead ? regId : (regId + '-M' + memberNum);
          const roleLabel = teamSizeNum <= 1
            ? ('Individual | Group: ' + regId)
            : (isLead
                ? ('Team Lead (' + memberNum + '/' + teamSizeNum + ') | Group: ' + regId)
                : ('Sub-Member ' + memberNum + '/' + teamSizeNum + ' (under ' + leadNameStr + ') | Group: ' + regId));
          const s1Seen = {};
          const s2Seen = {};

          tItems.forEach(function (tItem, tIdx) {
            const itemTopic = String(tItem.topic_name || reg.topic_name || 'General');
            const itemDates = String(tItem.dates || reg.selected_dates || '');
            const itemPkg = String(tItem.package_label || reg.package_label || '');
            const sec = classifyCodeTuitionSection(itemTopic, tItem.section);
            const masterPayable = (isLead && tIdx === 0) ? Number(reg.total_payable || 0) : 0;

            let secPayable = 0;
            if (isLead) {
              if (sec === 's2' && !s2Seen[subRegId]) {
                secPayable = Number(tItem.section_fee || reg.total_payable || 0);
                s2Seen[subRegId] = true;
              } else if (sec === 's1' && !s1Seen[subRegId]) {
                secPayable = Number(tItem.section_fee || reg.total_payable || 0);
                s1Seen[subRegId] = true;
              }
            }

            const makeRow = function (payableVal) {
              return {
                'Registration ID': subRegId,
                'Timestamp (IST)': tsStr,
                'Student Name': String((m && m.name) ? m.name : leadNameStr),
                'College Name': String((m && m.college) ? m.college : (reg.college_name || '')),
                'WhatsApp Number': isLead ? String(reg.whatsapp_number || '') : ('Lead: ' + String(reg.whatsapp_number || '')),
                'Semester': String(reg.semester || ''),
                'Transaction ID': isLead ? String(reg.transaction_id || '') : ('Paid via Lead ' + regId + ' (' + String(reg.transaction_id || '') + ')'),
                'Branch': String(reg.branch || ''),
                'Mode': String(reg.mode_label || reg.mode || ''),
                'Topic': itemTopic,
                'Selected Dates': itemDates,
                'Package': itemPkg,
                'Team Size': teamSizeNum,
                'Offline Batch': String(reg.offline_batch || 'N/A'),
                'Fee Per Student (INR)': Number(reg.fee_per_student || 0),
                'Total Payable (INR)': payableVal,
                'Email Address': isLead ? String(reg.email || '') : ('Lead: ' + String(reg.email || '')),
                'Screenshot URL': screenshotUrl,
                'Insta Rs.40 Discount': reg.insta_discount ? 'Yes (Rs.40)' : 'No',
                'Referral Code': String(reg.referral_code || ''),
                'Comments': String(reg.comments || ''),
                'Group Enquiry Details': String(reg.group_enquiry_summary || ''),
                'Status': String(reg.status || 'Pending Verification'),
                'Team Members (Names & Colleges for Certificate & Class Access)': isLead ? String(reg.team_members_details || '') : ('Sub of ' + leadNameStr + ' (' + regId + ')'),
                'Team Name': teamNameStr,
                'Team / Group ID & Role': roleLabel
              };
            };

            rowMapsToAppend.push(makeRow(masterPayable));
            if (sec === 's2') {
              s2RowMaps.push(makeRow(secPayable));
            } else {
              s1RowMaps.push(makeRow(secPayable));
            }
          });
        });
      } else {
        membersArr.forEach(function (m, idx) {
          const isLead = idx === 0;
          const memberNum = idx + 1;
          const subRegId = isLead ? regId : (regId + '-M' + memberNum);
          const roleLabel = teamSizeNum <= 1
            ? ('Individual | Group: ' + regId)
            : (isLead
                ? ('Team Lead (' + memberNum + '/' + teamSizeNum + ') | Group: ' + regId)
                : ('Sub-Member ' + memberNum + '/' + teamSizeNum + ' (under ' + leadNameStr + ') | Group: ' + regId));

          rowMapsToAppend.push({
            'Registration ID': subRegId,
            'Timestamp (IST)': tsStr,
            'Student Name': String((m && m.name) ? m.name : leadNameStr),
            'College Name': String((m && m.college) ? m.college : (reg.college_name || '')),
            'WhatsApp Number': isLead ? String(reg.whatsapp_number || '') : ('Lead: ' + String(reg.whatsapp_number || '')),
            'Semester': String(reg.semester || ''),
            'Transaction ID': isLead ? String(reg.transaction_id || '') : ('Paid via Lead ' + regId + ' (' + String(reg.transaction_id || '') + ')'),
            'Branch': String(reg.branch || ''),
            'Mode': String(reg.mode_label || reg.mode || ''),
            'Topic': String(reg.topic_name || ''),
            'Selected Dates': String(reg.selected_dates || ''),
            'Package': String(reg.package_label || ''),
            'Team Size': teamSizeNum,
            'Offline Batch': String(reg.offline_batch || 'N/A'),
            'Fee Per Student (INR)': Number(reg.fee_per_student || 0),
            'Total Payable (INR)': isLead ? Number(reg.total_payable || 0) : 0,
            'Email Address': isLead ? String(reg.email || '') : ('Lead: ' + String(reg.email || '')),
            'Screenshot URL': screenshotUrl,
            'Insta Rs.40 Discount': reg.insta_discount ? 'Yes (Rs.40)' : 'No',
            'Referral Code': String(reg.referral_code || ''),
            'Comments': String(reg.comments || ''),
            'Group Enquiry Details': String(reg.group_enquiry_summary || ''),
            'Status': String(reg.status || 'Pending Verification'),
            'Team Members (Names & Colleges for Certificate & Class Access)': isLead ? String(reg.team_members_details || '') : ('Sub of ' + leadNameStr + ' (' + regId + ')'),
            'Team Name': teamNameStr,
            'Team / Group ID & Role': roleLabel
          });
        });
      }

      // 3. Append all rows in batch to Master Workbook tabs
      appendRowsForSheet(allSheet, rowMapsToAppend);

      const modeLower = String(reg.mode || '').toLowerCase();
      if (modeLower === 'online') {
        appendRowsForSheet(ensureTab(ctx.masterSs, 'Online', HEADERS), rowMapsToAppend);
      } else if (modeLower === 'offline') {
        appendRowsForSheet(ensureTab(ctx.masterSs, 'Offline', HEADERS), rowMapsToAppend);
        const batchLower = String(reg.offline_batch || '').toLowerCase();
        if (batchLower === 'batch 1') {
          appendRowsForSheet(ensureTab(ctx.masterSs, 'Batch 1', HEADERS), rowMapsToAppend);
        } else if (batchLower === 'batch 2') {
          appendRowsForSheet(ensureTab(ctx.masterSs, 'Batch 2', HEADERS), rowMapsToAppend);
        }
      }

      if (reg.is_group_enquiry) {
        appendRowsForSheet(ensureTab(ctx.masterSs, 'Group Enquiries', HEADERS), rowMapsToAppend);
      }

      // 4. For Tuitions -> folder "tuition dec jan 2027" with ONLY 2 Excels (S1 Tuition & S2 Tuition). Otherwise keep Internship per-topic sheet.
      let topicInfo = null;
      if (isTuitionReg) {
        const tutFolder = ensureTuitionDecJanFolder();
        if (s1RowMaps.length > 0) {
          const s1Info = ensureTuitionSectionSheet(tutFolder, 's1');
          const s1Ss = SpreadsheetApp.openById(s1Info.id);
          appendRowsForSheet(ensureTab(s1Ss, 'Registrations', HEADERS), s1RowMaps);
          topicInfo = s1Info;
        }
        if (s2RowMaps.length > 0) {
          const s2Info = ensureTuitionSectionSheet(tutFolder, 's2');
          const s2Ss = SpreadsheetApp.openById(s2Info.id);
          appendRowsForSheet(ensureTab(s2Ss, 'Registrations', HEADERS), s2RowMaps);
          if (!topicInfo) topicInfo = s2Info;
        }
        if (!topicInfo) {
          topicInfo = ensureTuitionSectionSheet(tutFolder, 's1');
        }
      } else {
        topicInfo = ensureTopicSpreadsheet(ctx.topicFolder, reg.topic_name || 'General', reg.selected_dates || '', reg.submitted_at || '');
        const topicSs = SpreadsheetApp.openById(topicInfo.id);
        const topicSheet = ensureTab(topicSs, 'Registrations', HEADERS);
        const defaultSheet = topicSs.getSheetByName('Sheet1');
        if (defaultSheet && topicSs.getSheets().length > 1 && defaultSheet.getLastRow() === 0) {
          topicSs.deleteSheet(defaultSheet);
        }
        appendRowsForSheet(topicSheet, rowMapsToAppend);
      }

      SpreadsheetApp.flush();
      const gids = getTabGids(ctx.masterSs);

      return jsonOut({
        ok: true,
        multiTopicHandled: isTuitionReg,
        reg_id: regId,
        screenshotUrl: screenshotUrl,
        topicSheetName: topicInfo.name,
        topicSheetId: topicInfo.id,
        topicSheetUrl: topicInfo.url,
        masterSheetUrl: ctx.masterSs.getUrl(),
        onlineGid: gids.onlineGid,
        offlineGid: gids.offlineGid,
        batch1Gid: gids.batch1Gid,
        batch2Gid: gids.batch2Gid
      });
    }

    if (action === 'init_summer_prereg_sheet') {
      const sprInfo = ensureSummerPreRegSpreadsheet(ctx.rootFolder);
      return jsonOut({
        ok: true,
        sheetName: sprInfo.name,
        sheetId: sprInfo.id,
        sheetUrl: sprInfo.url
      });
    }

    if (action === 'submit_summer_prereg') {
      const prereg = body.prereg || {};
      const preregId = String(prereg.prereg_id || '').trim();
      if (!preregId) return jsonOut({ ok: false, error: 'Missing Pre-Reg ID.' });

      const sprInfo = ensureSummerPreRegSpreadsheet(ctx.rootFolder);
      const sprSs = SpreadsheetApp.openById(sprInfo.id);
      const sprSheet = ensureTab(sprSs, 'Pre-Registrations', SUMMER_PREREG_HEADERS);
      const def = sprSs.getSheetByName('Sheet1');
      if (def && sprSs.getSheets().length > 1 && def.getLastRow() === 0) {
        sprSs.deleteSheet(def);
      }

      if (hasRegId(sprSheet, preregId)) {
        return jsonOut({
          ok: true,
          duplicate: true,
          prereg_id: preregId,
          sheetName: sprInfo.name,
          sheetId: sprInfo.id,
          sheetUrl: sprInfo.url
        });
      }

      const tsStr = String(prereg.submitted_at || Utilities.formatDate(new Date(), 'Asia/Kolkata', 'yyyy-MM-dd HH:mm:ss'));
      const topicsStr = Array.isArray(prereg.topics) && prereg.topics.length > 0
        ? prereg.topics.join(', ')
        : String(prereg.topics_text || '');

      appendRowsForSheet(sprSheet, [{
        'Pre-Reg ID': preregId,
        'Timestamp (IST)': tsStr,
        'Application Role': String(prereg.role_type || 'Student Pre-Reg'),
        'Student Name': String(prereg.student_name || ''),
        'College Name': String(prereg.college_name || ''),
        'Contact Number': String(prereg.contact_number || ''),
        'Selected Topics': topicsStr,
        'Friends / Group Size': String(prereg.group_size || '1'),
        'Mode': String(prereg.mode || ''),
        'Location / Online Type': String(prereg.location_choice || ''),
        'Preferred Month': String(prereg.preferred_month || 'Apr–Jul 2027'),
        'Program Duration': String(prereg.duration || '1 Week – 3 Months'),
        'Notes': String(prereg.notes || '')
      }]);
      SpreadsheetApp.flush();

      return jsonOut({
        ok: true,
        prereg_id: preregId,
        sheetName: sprInfo.name,
        sheetId: sprInfo.id,
        sheetUrl: sprInfo.url
      });
    }

    return jsonOut({ ok: false, error: 'Unsupported action: ' + action });
  } catch (err) {
    return jsonOut({ ok: false, error: err && err.message ? err.message : String(err) });
  } finally {
    try { lock.releaseLock(); } catch (ignore) {}
  }
}

function verifySecret(incoming) {
  if (!SECRET_TOKEN || SECRET_TOKEN === 'PASTE_YOUR_ADMIN_SECRET_HERE') {
    return true;
  }
  return String(incoming || '').trim() === SECRET_TOKEN;
}

function ensureDriveContext() {
  const props = PropertiesService.getScriptProperties();
  let rootFolder = getFolderByIdSafe(props.getProperty('ROOT_FOLDER_ID'));
  if (!rootFolder) {
    rootFolder = getOrCreateFolder(DriveApp.getRootFolder(), ROOT_FOLDER_NAME);
    props.setProperty('ROOT_FOLDER_ID', rootFolder.getId());
  }

  let screenshotFolder = getFolderByIdSafe(props.getProperty('SCREENSHOT_FOLDER_ID'));
  if (!screenshotFolder) {
    screenshotFolder = getOrCreateFolder(rootFolder, SCREENSHOT_FOLDER_NAME);
    props.setProperty('SCREENSHOT_FOLDER_ID', screenshotFolder.getId());
  }

  let topicFolder = getFolderByIdSafe(props.getProperty('TOPIC_FOLDER_ID'));
  if (!topicFolder) {
    topicFolder = getOrCreateFolder(rootFolder, TOPIC_SHEETS_FOLDER_NAME);
    props.setProperty('TOPIC_FOLDER_ID', topicFolder.getId());
  }

  let masterSs = null;
  const cachedMasterId = props.getProperty('MASTER_SHEET_ID');
  if (cachedMasterId) {
    try { masterSs = SpreadsheetApp.openById(cachedMasterId); } catch (ignore) { masterSs = null; }
  }
  if (!masterSs) {
    const masterFile = findSpreadsheetByName(rootFolder, MASTER_SHEET_NAME);
    if (masterFile) {
      masterSs = SpreadsheetApp.openById(masterFile.getId());
    } else {
      masterSs = SpreadsheetApp.create(MASTER_SHEET_NAME);
      DriveApp.getFileById(masterSs.getId()).moveTo(rootFolder);
    }
    props.setProperty('MASTER_SHEET_ID', masterSs.getId());
    ensureTab(masterSs, 'All Registrations', HEADERS);
    ensureTab(masterSs, 'Online', HEADERS);
    ensureTab(masterSs, 'Offline', HEADERS);
    ensureTab(masterSs, 'Batch 1', HEADERS);
    ensureTab(masterSs, 'Batch 2', HEADERS);
    ensureTab(masterSs, 'Group Enquiries', HEADERS);
    const def = masterSs.getSheetByName('Sheet1');
    if (def && masterSs.getSheets().length > 1 && def.getLastRow() === 0) {
      masterSs.deleteSheet(def);
    }
  }

  return {
    rootFolder: rootFolder,
    screenshotFolder: screenshotFolder,
    topicFolder: topicFolder,
    masterSs: masterSs
  };
}

function getFolderByIdSafe(id) {
  if (!id) return null;
  try {
    const f = DriveApp.getFolderById(id);
    if (!f.isTrashed()) return f;
  } catch (ignore) {}
  return null;
}

function getOrCreateFolder(parentFolder, name) {
  const it = parentFolder.getFoldersByName(name);
  if (it.hasNext()) return it.next();
  return parentFolder.createFolder(name);
}

function findSpreadsheetByName(folder, name) {
  const it = folder.getFilesByName(name);
  while (it.hasNext()) {
    const f = it.next();
    if (f.getMimeType() === MimeType.GOOGLE_SHEETS) {
      return f;
    }
  }
  return null;
}

function sanitizeFileName(name) {
  return String(name || 'Topic').replace(/[\\/:*?"<>|]/g, '-').trim().substring(0, 120);
}

function buildMonthTopicFileName(topicName, selectedDates, fallbackDate) {
  const cleanTopic = String(topicName || 'General').trim();
  const dateStr = String(selectedDates || '').trim();
  const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  let monthPrefix = '';

  const mMatch = dateStr.match(/\b(Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)[a-z]*\b/i);
  if (mMatch) {
    const rawM = mMatch[1].substring(0, 3).toLowerCase();
    const found = monthNames.find(function (m) { return m.toLowerCase() === rawM; });
    if (found) {
      const yMatch = dateStr.match(/\b(20\d{2})\b/);
      let yr = yMatch ? yMatch[1] : '';
      if (!yr) {
        // Current 2026-2027 season: Jan-Jun -> 2027, Jul-Dec -> 2026
        const mIdx = monthNames.indexOf(found);
        yr = mIdx <= 5 ? '2027' : '2026';
      }
      monthPrefix = found + ' ' + yr;
    }
  }
  if (!monthPrefix) {
    const dt = fallbackDate ? new Date(String(fallbackDate).replace(' ', 'T')) : new Date();
    const validDt = isNaN(dt.getTime()) ? new Date() : dt;
    monthPrefix = monthNames[validDt.getMonth()] + ' ' + validDt.getFullYear();
  }
  return sanitizeFileName(monthPrefix + ' - ' + cleanTopic);
}

function findTopicFileMatch(topicFolder, topicName) {
  const cleanTarget = sanitizeFileName(topicName);
  const exact = findSpreadsheetByName(topicFolder, cleanTarget);
  if (exact) return exact;
  const it = topicFolder.getFilesByType(MimeType.GOOGLE_SHEETS);
  const suffix = ' - ' + cleanTarget;
  while (it.hasNext()) {
    const f = it.next();
    if (f.getName() === cleanTarget || f.getName().endsWith(suffix)) {
      return f;
    }
  }
  return null;
}

function listTopicSheetsInFolder(topicFolder) {
  const items = [];
  const it = topicFolder.getFilesByType(MimeType.GOOGLE_SHEETS);
  while (it.hasNext()) {
    const f = it.next();
    if (f.isTrashed()) continue;
    items.push({
      name: f.getName(),
      id: f.getId(),
      url: f.getUrl()
    });
  }
  items.sort(function (a, b) {
    return a.name.localeCompare(b.name);
  });
  return items;
}

function ensureTopicSpreadsheet(topicFolder, topicName, selectedDates, fallbackDate) {
  const cleanName = buildMonthTopicFileName(topicName, selectedDates, fallbackDate);
  const props = PropertiesService.getScriptProperties();
  const propKey = 'TOPIC_ID_' + cleanName;
  const cachedId = props.getProperty(propKey);
  if (cachedId) {
    try {
      const f = DriveApp.getFileById(cachedId);
      if (!f.isTrashed()) {
        return { name: cleanName, id: cachedId, url: 'https://docs.google.com/spreadsheets/d/' + cachedId + '/edit' };
      }
    } catch (ignore) {}
  }
  const existing = findSpreadsheetByName(topicFolder, cleanName);
  if (existing) {
    props.setProperty(propKey, existing.getId());
    return { name: existing.getName(), id: existing.getId(), url: existing.getUrl() };
  }
  const ss = SpreadsheetApp.create(cleanName);
  const file = DriveApp.getFileById(ss.getId());
  file.moveTo(topicFolder);
  ensureTab(ss, 'Registrations', HEADERS);
  props.setProperty(propKey, ss.getId());
  return { name: cleanName, id: ss.getId(), url: ss.getUrl() };
}

function ensureTab(ss, tabName, headers) {
  let sh = ss.getSheetByName(tabName);
  if (!sh) {
    sh = ss.insertSheet(tabName);
  }
  const lastRow = sh.getLastRow();
  if (lastRow === 0) {
    sh.appendRow(headers);
    sh.getRange(1, 1, 1, headers.length).setFontWeight('bold').setBackground('#e0f2fe');
    sh.setFrozenRows(1);
  } else if (lastRow === 1) {
    const existingCols = sh.getLastColumn();
    const existingHeaders = existingCols > 0 ? sh.getRange(1, 1, 1, existingCols).getValues()[0].map(function (h) { return String(h || '').trim(); }) : [];
    const same = existingHeaders.length === headers.length && headers.every(function (h, i) { return existingHeaders[i] === h; });
    if (!same) {
      sh.getRange(1, 1, 1, headers.length).setValues([headers]).setFontWeight('bold').setBackground('#e0f2fe');
      if (existingCols > headers.length) {
        sh.getRange(1, headers.length + 1, 1, existingCols - headers.length).clearContent().setBackground(null);
      }
      sh.setFrozenRows(1);
    }
  }
  return sh;
}

function getTabGids(masterSs) {
  const map = {};
  const pairs = [
    ['Online', 'onlineGid'],
    ['Offline', 'offlineGid'],
    ['Batch 1', 'batch1Gid'],
    ['Batch 2', 'batch2Gid']
  ];
  pairs.forEach(function (p) {
    const sh = masterSs.getSheetByName(p[0]);
    map[p[1]] = sh ? String(sh.getSheetId()) : '';
  });
  return map;
}

function saveScreenshotToDrive(folder, regId, studentName, dataUri) {
  const match = String(dataUri).match(/^data:(image\/[a-zA-Z0-9.+-]+);base64,(.+)$/);
  if (!match) return '';
  const mime = match[1];
  const ext = mime.indexOf('png') !== -1 ? 'png' : 'jpg';
  const bytes = Utilities.base64Decode(match[2]);
  const safeName = regId + ' - ' + sanitizeFileName(studentName) + '.' + ext;
  const blob = Utilities.newBlob(bytes, mime, safeName);
  const file = folder.createFile(blob);
  // Stored privately inside your Google Drive; accessible via file.getUrl() when logged into your admin Google account
  return file.getUrl();
}

function hasRegId(sheet, regId) {
  const lastRow = sheet.getLastRow();
  if (lastRow <= 1) return false;
  const ids = sheet.getRange(2, 1, lastRow - 1, 1).getValues();
  for (let i = 0; i < ids.length; i++) {
    if (String(ids[i][0]).trim() === regId) return true;
  }
  return false;
}

function appendRowsBatch(sheet, rows) {
  if (!rows || rows.length === 0) return;
  const startRow = sheet.getLastRow() + 1;
  sheet.getRange(startRow, 1, rows.length, rows[0].length).setValues(rows);
}

function appendRowsForSheet(sheet, rowMaps) {
  if (!rowMaps || rowMaps.length === 0) return;
  const lastCol = sheet.getLastColumn();
  const sheetHeaders = (lastCol > 0 && sheet.getLastRow() >= 1)
    ? sheet.getRange(1, 1, 1, lastCol).getValues()[0].map(function (h) { return String(h || '').trim(); }).filter(function (h) { return h !== ''; })
    : HEADERS;
  const targetHeaders = sheetHeaders.length > 0 ? sheetHeaders : HEADERS;
  const rows = rowMaps.map(function (map) {
    return targetHeaders.map(function (colName) {
      return Object.prototype.hasOwnProperty.call(map, colName) ? map[colName] : '';
    });
  });
  appendRowsBatch(sheet, rows);
}

function updateStatusInSheet(sheet, regId, newStatus) {
  const lastRow = sheet.getLastRow();
  if (lastRow <= 1) return false;
  const ids = sheet.getRange(2, 1, lastRow - 1, 1).getValues();
  const headerRow = sheet.getRange(1, 1, 1, sheet.getLastColumn()).getValues()[0].map(function (h) { return String(h || '').trim(); });
  const idx = headerRow.indexOf('Status');
  if (idx === -1) return false;
  const statusCol = idx + 1;
  const basePrefix = regId.replace(/-M\d+$/, '');
  let updated = false;
  for (let i = 0; i < ids.length; i++) {
    const cellId = String(ids[i][0]).trim();
    if (cellId === basePrefix || cellId.indexOf(basePrefix + '-M') === 0) {
      sheet.getRange(i + 2, statusCol).setValue(newStatus);
      updated = true;
    }
  }
  return updated;
}

function classifyCodeTuitionSection(topicName, explicitSec) {
  const s = String(explicitSec || '').toLowerCase().trim();
  if (s === 's1' || s === 's2') return s;
  const n = String(topicName || '').toLowerCase();
  if (/\bs2\b/.test(n) || n.indexOf('gxest204') !== -1 || n.indexOf('programming in c') !== -1) {
    return 's2';
  }
  return 's1';
}

function ensureTuitionDecJanFolder() {
  const props = PropertiesService.getScriptProperties();
  let folder = getFolderByIdSafe(props.getProperty('TUT_DEC_JAN_FOLDER_ID'));
  if (!folder) {
    folder = getOrCreateFolder(DriveApp.getRootFolder(), 'tuition dec jan 2027');
    props.setProperty('TUT_DEC_JAN_FOLDER_ID', folder.getId());
  }
  return folder;
}

function ensureTuitionSectionSheet(tutFolder, sectionKey) {
  const sec = String(sectionKey || '').toLowerCase() === 's2' ? 's2' : 's1';
  const cleanName = sec === 's2' ? 'S2 Tuition' : 'S1 Tuition';
  const props = PropertiesService.getScriptProperties();
  const propKey = 'TUT_CODE_SEC_ID_' + sec;
  const cachedId = props.getProperty(propKey);
  if (cachedId) {
    try {
      const f = DriveApp.getFileById(cachedId);
      if (!f.isTrashed()) {
        return { name: cleanName, id: cachedId, url: 'https://docs.google.com/spreadsheets/d/' + cachedId + '/edit' };
      }
    } catch (ignore) {}
  }
  const existing = findSpreadsheetByName(tutFolder, cleanName);
  if (existing) {
    props.setProperty(propKey, existing.getId());
    return { name: existing.getName(), id: existing.getId(), url: existing.getUrl() };
  }
  const ss = SpreadsheetApp.create(cleanName);
  DriveApp.getFileById(ss.getId()).moveTo(tutFolder);
  ensureTab(ss, 'Registrations', HEADERS);
  const def = ss.getSheetByName('Sheet1');
  if (def && ss.getSheets().length > 1 && def.getLastRow() === 0) {
    ss.deleteSheet(def);
  }
  props.setProperty(propKey, ss.getId());
  return { name: cleanName, id: ss.getId(), url: ss.getUrl() };
}

function ensureSummerPreRegSpreadsheet(rootFolder) {
  const props = PropertiesService.getScriptProperties();
  const cachedId = props.getProperty('SUMMER_PREREG_SHEET_ID');
  if (cachedId) {
    try {
      const f = DriveApp.getFileById(cachedId);
      if (!f.isTrashed()) {
        return { name: SUMMER_PREREG_SHEET_NAME, id: cachedId, url: 'https://docs.google.com/spreadsheets/d/' + cachedId + '/edit' };
      }
    } catch (ignore) {}
  }
  const existing = findSpreadsheetByName(rootFolder, SUMMER_PREREG_SHEET_NAME);
  if (existing) {
    props.setProperty('SUMMER_PREREG_SHEET_ID', existing.getId());
    return { name: existing.getName(), id: existing.getId(), url: existing.getUrl() };
  }
  const ss = SpreadsheetApp.create(SUMMER_PREREG_SHEET_NAME);
  DriveApp.getFileById(ss.getId()).moveTo(rootFolder);
  ensureTab(ss, 'Pre-Registrations', SUMMER_PREREG_HEADERS);
  const def = ss.getSheetByName('Sheet1');
  if (def && ss.getSheets().length > 1 && def.getLastRow() === 0) {
    ss.deleteSheet(def);
  }
  props.setProperty('SUMMER_PREREG_SHEET_ID', ss.getId());
  return { name: SUMMER_PREREG_SHEET_NAME, id: ss.getId(), url: ss.getUrl() };
}
