/**
 * RETECHNOX TUITION REGISTRATION - GOOGLE APPS SCRIPT BACKEND
 * Handles Google Sheets storage (Master + Tuition-wise files + Online/Offline/Batch 1/Batch 2 tabs)
 * and private Google Drive payment screenshot storage in the exact 18-column Excel format.
 *
 * SETUP INSTRUCTIONS:
 * 1. Open https://script.google.com and create a New Project ("Retechnox Tuition Sync").
 * 2. Paste this entire file into Code.gs, replacing the existing content.
 * 3. Copy the "GAS Secret Token" from Website Admin -> Tuitions 3-Page Form -> Settings,
 *    and paste it into SECRET_TOKEN below.
 * 4. Click Deploy -> New deployment -> Type: Web app
 *    - Execute as: Me (your Google account)
 *    - Who has access: Anyone
 * 5. Authorize Drive & Sheets permissions, copy the Web App URL (.../exec),
 *    and paste it into Website Admin -> Tuitions 3-Page Form -> Settings.
 */

const SECRET_TOKEN = 'PASTE_YOUR_ADMIN_SECRET_HERE';
const ROOT_FOLDER_NAME = 'Retechnox Tuition Data';
const MASTER_SHEET_NAME = 'Retechnox Master Tuitions';
const SCREENSHOT_FOLDER_NAME = 'Tuition Payment Screenshots';
const TOPIC_SHEETS_FOLDER_NAME = 'tuition dec jan 2027';
const S1_SHEET_NAME = 'S1 Tuition';
const S2_SHEET_NAME = 'S2 Tuition';

const HEADERS = [
  'Timestamp',
  'YOUR NAME',
  'NAME OF COLLEGE',
  'WHATSAPP NUMBER',
  'TRANSACTION ID OF PAYMENT',
  'SEMESTER & BRANCH',
  'SELECTED TUITION',
  'Selected Dates',
  'WHICH ?',
  'HOW MANY STUDENTS',
  'MAIL ID',
  'Send payment screenshot to +91 6238795437 ?',
  'Join the WhatsApp group (DONE)',
  'Want an Extra ₹40 Discount?',
  'REFFERAL CODE',
  'COMMENTS',
  'Screenshot URL',
  'Registration ID',
  'Mode',
  'Offline Batch',
  'Total Payable (INR)',
  'Status'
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
    if (action === 'ping') {
      const ctx = ensureDriveContext();
      const gids = getTabGids(ctx.masterSs);
      const sheets = listTopicSheetsInFolder(ctx.topicFolder);
      return jsonOut({
        ok: true,
        message: 'Connected to Tuition Google Drive & Sheets successfully.',
        masterSheetUrl: ctx.masterSs.getUrl(),
        tabs: gids,
        onlineGid: gids.onlineGid,
        offlineGid: gids.offlineGid,
        batch1Gid: gids.batch1Gid,
        batch2Gid: gids.batch2Gid,
        driveSheets: sheets,
        topicSheets: sheets
      });
    }

    if (action === 'list_drive_sheets') {
      const ctx = ensureDriveContext();
      const gids = getTabGids(ctx.masterSs);
      const sheets = listTopicSheetsInFolder(ctx.topicFolder);
      return jsonOut({
        ok: true,
        masterSheetUrl: ctx.masterSs.getUrl(),
        tabs: gids,
        onlineGid: gids.onlineGid,
        offlineGid: gids.offlineGid,
        batch1Gid: gids.batch1Gid,
        batch2Gid: gids.batch2Gid,
        driveSheets: sheets,
        topicSheets: sheets
      });
    }

    if (action === 'list') {
      const ctx = ensureDriveContext();
      const requestedTab = String(params.tab || 'All Registrations').trim() || 'All Registrations';
      const allSheet = ensureTab(ctx.masterSs, requestedTab, HEADERS);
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
      for (let i = values.length - 1; i >= 1; i--) {
        const r = values[i];
        const getVal = function (names, fallback, defVal) {
          const list = Array.isArray(names) ? names : [names];
          for (let j = 0; j < list.length; j++) {
            const idx = colIdx(list[j], -1);
            if (idx !== -1 && idx < r.length) {
              return String(r[idx] !== undefined && r[idx] !== null ? r[idx] : (defVal || ''));
            }
          }
          if (fallback >= 0 && fallback < r.length) {
            return String(r[fallback] !== undefined && r[fallback] !== null ? r[fallback] : (defVal || ''));
          }
          return defVal || '';
        };
        const rowObj = {
          reg_id: getVal(['Registration ID'], 16, ''),
          timestamp: getVal(['Timestamp', 'Timestamp (IST)'], 0, ''),
          student_name: getVal(['YOUR NAME', 'Student Name'], 1, ''),
          college_name: getVal(['NAME OF COLLEGE', 'College Name'], 2, ''),
          whatsapp_number: getVal(['WHATSAPP NUMBER', 'WhatsApp Number'], 3, ''),
          transaction_id: getVal(['TRANSACTION ID OF PAYMENT', 'Transaction ID'], 4, ''),
          semester_branch: getVal(['SEMESTER & BRANCH'], 5, ''),
          topic_name: getVal(['SELECTED TUITION', 'Topic'], 6, ''),
          package_label: getVal(['WHICH ?', 'Package'], 7, ''),
          team_size: getVal(['HOW MANY STUDENTS', 'Team Size'], 8, ''),
          email: getVal(['MAIL ID', 'Email Address'], 9, ''),
          wa_proof_sent: getVal(['Send payment screenshot to +91 6238795437 ?'], 10, ''),
          wa_group_joined: getVal(['Join the WhatsApp group (DONE)'], 11, ''),
          insta_offer: getVal(['Want an Extra ₹40 Discount?'], 12, ''),
          referral_code: getVal(['REFFERAL CODE'], 13, ''),
          comments: getVal(['COMMENTS'], 14, ''),
          screenshot_url: getVal(['Screenshot URL'], 15, ''),
          mode: getVal(['Mode'], 17, ''),
          offline_batch: getVal(['Offline Batch'], 18, ''),
          total_payable: getVal(['Total Payable (INR)'], 19, ''),
          status: getVal(['Status'], 20, 'Pending Verification')
        };

        if (modeFilter && rowObj.mode.toLowerCase() !== modeFilter) continue;
        if (topicFilter && rowObj.topic_name.toLowerCase() !== topicFilter) continue;
        if (batchFilter && rowObj.offline_batch.toLowerCase() !== batchFilter) continue;
        if (statusFilter && rowObj.status.toLowerCase() !== statusFilter) continue;
        if (dateFilter && rowObj.timestamp.toLowerCase().indexOf(dateFilter) === -1) continue;
        if (search) {
          const hay = (rowObj.reg_id + ' ' + rowObj.student_name + ' ' + rowObj.whatsapp_number + ' ' + rowObj.email + ' ' + rowObj.transaction_id + ' ' + rowObj.referral_code).toLowerCase();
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

    if (action === 'init_all_topic_sheets') {
      ['All Registrations', 'Online', 'Offline', 'Batch 1', 'Batch 2', 'Group Enquiries'].forEach(function (tabName) {
        ensureTab(ctx.masterSs, tabName, HEADERS);
      });
      ensureSectionSpreadsheet(ctx.topicFolder, 's1');
      ensureSectionSpreadsheet(ctx.topicFolder, 's2');
      const gids = getTabGids(ctx.masterSs);
      const sheets = listTopicSheetsInFolder(ctx.topicFolder);
      return jsonOut({
        ok: true,
        masterSheetUrl: ctx.masterSs.getUrl(),
        tabs: gids,
        onlineGid: gids.onlineGid,
        offlineGid: gids.offlineGid,
        batch1Gid: gids.batch1Gid,
        batch2Gid: gids.batch2Gid,
        driveSheets: sheets,
        topicSheets: sheets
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

      [S1_SHEET_NAME, S2_SHEET_NAME].forEach(function (secFileName) {
        const secFile = findSpreadsheetByName(ctx.topicFolder, secFileName);
        if (secFile) {
          const secSs = SpreadsheetApp.openById(secFile.getId());
          updateStatusInSheet(secSs.getSheets()[0], regId, newStatus);
        }
      });
      return jsonOut({ ok: true, reg_id: regId, status: newStatus });
    }

    if (action === 'init_all_topic_sheets') {
      ['All Registrations', 'Online', 'Offline', 'Batch 1', 'Batch 2', 'Group Enquiries'].forEach(function (tabName) {
        ensureTab(ctx.masterSs, tabName, HEADERS);
      });
      // Only 2 Excel files inside "tuition dec jan 2027": S1 Tuition & S2 Tuition
      ensureSectionSpreadsheet(ctx.topicFolder, 's1');
      ensureSectionSpreadsheet(ctx.topicFolder, 's2');
      const gids = getTabGids(ctx.masterSs);
      const sheets = listTopicSheetsInFolder(ctx.topicFolder);
      return jsonOut({
        ok: true,
        masterSheetUrl: ctx.masterSs.getUrl(),
        tabs: gids,
        onlineGid: gids.onlineGid,
        offlineGid: gids.offlineGid,
        batch1Gid: gids.batch1Gid,
        batch2Gid: gids.batch2Gid,
        driveSheets: sheets,
        topicSheets: sheets
      });
    }

    if (action === 'submit_registration') {
      const reg = body.registration || {};
      const regId = String(reg.reg_id || '').trim();
      if (!regId) return jsonOut({ ok: false, error: 'Missing registration ID.' });

      const topicItems = extractTuitionTopicItems(reg);
      const firstSec = classifyTuitionSection(topicItems[0].topic_name, topicItems[0].section);

      const allSheet = ensureTab(ctx.masterSs, 'All Registrations', HEADERS);
      if (hasRegId(allSheet, regId)) {
        const secSsInfo = ensureSectionSpreadsheet(ctx.topicFolder, firstSec);
        const gids = getTabGids(ctx.masterSs);
        return jsonOut({
          ok: true,
          duplicate: true,
          reg_id: regId,
          topicSheetName: secSsInfo.name,
          topicSheetId: secSsInfo.id,
          topicSheetUrl: secSsInfo.url,
          masterSheetUrl: ctx.masterSs.getUrl(),
          onlineGid: gids.onlineGid,
          offlineGid: gids.offlineGid,
          batch1Gid: gids.batch1Gid,
          batch2Gid: gids.batch2Gid
        });
      }

      let screenshotUrl = '';
      if (reg.screenshot_base64 && String(reg.screenshot_base64).indexOf('data:image/') === 0) {
        screenshotUrl = saveScreenshotToDrive(ctx.screenshotFolder, regId, reg.student_name || 'Student', reg.screenshot_base64);
      }

      const teamSizeNum = Math.max(1, Number(reg.team_size || 1));
      const membersArr = (Array.isArray(reg.team_members) && reg.team_members.length > 0)
        ? reg.team_members
        : [{ name: String(reg.student_name || ''), college: String(reg.college_name || '') }];
      const leadNameStr = String(reg.student_name || '');
      const tsStr = String(reg.submitted_at || Utilities.formatDate(new Date(), 'Asia/Kolkata', 'yyyy-MM-dd HH:mm:ss'));
      const semBranchStr = String(reg.semester_branch || ((reg.semester || '') + (reg.branch ? ' • ' + reg.branch : ''))).trim();
      const waProofStr = String(reg.wa_proof_confirmed || 'YES');
      const waDoneStr = String(reg.wa_group_done || 'DONE');
      const instaStr = reg.insta_followed ? 'OK (₹40 Offer)' : '-';
      const instaShortStr = reg.insta_discount ? 'Yes (Rs.40)' : 'No';

      const masterRowMaps = [];
      const s1RowMaps = [];
      const s2RowMaps = [];

      membersArr.forEach(function (m, idx) {
        const isLead = idx === 0;
        const memberNum = idx + 1;
        const subRegId = isLead ? regId : (regId + '-M' + memberNum);
        const sName = String((m && m.name) ? m.name : leadNameStr);
        const cName = String((m && m.college) ? m.college : (reg.college_name || ''));
        const waNum = isLead ? String(reg.whatsapp_number || '') : ('Lead: ' + String(reg.whatsapp_number || ''));
        const txNum = isLead ? String(reg.transaction_id || '') : ('Paid via Lead ' + regId + ' (' + String(reg.transaction_id || '') + ')');
        const mailAddr = isLead ? String(reg.email || '') : ('Lead: ' + String(reg.email || ''));
        const s1Seen = {};
        const s2Seen = {};

        topicItems.forEach(function (tItem, tIdx) {
          const itemTopic = String(tItem.topic_name || reg.topic_name || 'General');
          const itemDates = String(tItem.dates || reg.selected_dates || '');
          const itemPkg = String(tItem.package_label || reg.package_label || '');
          const sec = classifyTuitionSection(itemTopic, tItem.section);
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

          const buildRowObj = function (payableAmount) {
            return {
              'Timestamp': tsStr,
              'Timestamp (IST)': tsStr,
              'YOUR NAME': sName,
              'Student Name': sName,
              'NAME OF COLLEGE': cName,
              'College Name': cName,
              'WHATSAPP NUMBER': waNum,
              'WhatsApp Number': waNum,
              'TRANSACTION ID OF PAYMENT': txNum,
              'Transaction ID': txNum,
              'SEMESTER & BRANCH': semBranchStr,
              'Semester': String(reg.semester || ''),
              'Branch': String(reg.branch || ''),
              'SELECTED TUITION': itemTopic,
              'Topic': itemTopic,
              'Selected Dates': itemDates,
              'WHICH ?': itemPkg,
              'Package': itemPkg,
              'HOW MANY STUDENTS': teamSizeNum,
              'Team Size': teamSizeNum,
              'MAIL ID': mailAddr,
              'Email Address': mailAddr,
              'Send payment screenshot to +91 6238795437 ?': waProofStr,
              'Join the WhatsApp group (DONE)': waDoneStr,
              'Want an Extra ₹40 Discount?': instaStr,
              'Insta Rs.40 Discount': instaShortStr,
              'REFFERAL CODE': String(reg.referral_code || ''),
              'Referral Code': String(reg.referral_code || ''),
              'COMMENTS': String(reg.comments || ''),
              'Comments': String(reg.comments || ''),
              'Screenshot URL': screenshotUrl,
              'Registration ID': subRegId,
              'Mode': String(reg.mode_label || reg.mode || ''),
              'Offline Batch': String(reg.offline_batch || 'N/A'),
              'Fee Per Student (INR)': Number(reg.fee_per_student || 0),
              'Total Payable (INR)': payableAmount,
              'Status': String(reg.status || 'Pending Verification')
            };
          };

          masterRowMaps.push(buildRowObj(masterPayable));
          if (sec === 's2') {
            s2RowMaps.push(buildRowObj(secPayable));
          } else {
            s1RowMaps.push(buildRowObj(secPayable));
          }
        });
      });

      appendRowsForSheet(allSheet, masterRowMaps);

      const modeLower = String(reg.mode || '').toLowerCase();
      if (modeLower === 'online') {
        appendRowsForSheet(ensureTab(ctx.masterSs, 'Online', HEADERS), masterRowMaps);
      } else if (modeLower === 'offline') {
        appendRowsForSheet(ensureTab(ctx.masterSs, 'Offline', HEADERS), masterRowMaps);
        const batchLower = String(reg.offline_batch || '').toLowerCase();
        if (batchLower === 'batch 1') {
          appendRowsForSheet(ensureTab(ctx.masterSs, 'Batch 1', HEADERS), masterRowMaps);
        } else if (batchLower === 'batch 2') {
          appendRowsForSheet(ensureTab(ctx.masterSs, 'Batch 2', HEADERS), masterRowMaps);
        }
      }

      if (reg.is_group_enquiry) {
        appendRowsForSheet(ensureTab(ctx.masterSs, 'Group Enquiries', HEADERS), masterRowMaps);
      }

      // Only 2 Excel files inside "tuition dec jan 2027": S1 Tuition and S2 Tuition
      let primarySectionInfo = null;
      if (s1RowMaps.length > 0) {
        const s1Info = ensureSectionSpreadsheet(ctx.topicFolder, 's1');
        const s1Ss = SpreadsheetApp.openById(s1Info.id);
        const s1Sheet = ensureTab(s1Ss, 'Registrations', HEADERS);
        appendRowsForSheet(s1Sheet, s1RowMaps);
        primarySectionInfo = s1Info;
      }
      if (s2RowMaps.length > 0) {
        const s2Info = ensureSectionSpreadsheet(ctx.topicFolder, 's2');
        const s2Ss = SpreadsheetApp.openById(s2Info.id);
        const s2Sheet = ensureTab(s2Ss, 'Registrations', HEADERS);
        appendRowsForSheet(s2Sheet, s2RowMaps);
        if (!primarySectionInfo) {
          primarySectionInfo = s2Info;
        }
      }
      if (!primarySectionInfo) {
        primarySectionInfo = ensureSectionSpreadsheet(ctx.topicFolder, firstSec);
      }

      SpreadsheetApp.flush();
      const gids = getTabGids(ctx.masterSs);

      return jsonOut({
        ok: true,
        multiTopicHandled: true,
        reg_id: regId,
        screenshotUrl: screenshotUrl,
        topicSheetName: primarySectionInfo.name,
        topicSheetId: primarySectionInfo.id,
        topicSheetUrl: primarySectionInfo.url,
        masterSheetUrl: ctx.masterSs.getUrl(),
        onlineGid: gids.onlineGid,
        offlineGid: gids.offlineGid,
        batch1Gid: gids.batch1Gid,
        batch2Gid: gids.batch2Gid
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
  let rootFolder = getFolderByIdSafe(props.getProperty('TUT_ROOT_FOLDER_ID'));
  if (!rootFolder) {
    rootFolder = getOrCreateFolder(DriveApp.getRootFolder(), ROOT_FOLDER_NAME);
    props.setProperty('TUT_ROOT_FOLDER_ID', rootFolder.getId());
  }

  let screenshotFolder = getFolderByIdSafe(props.getProperty('TUT_SCREENSHOT_FOLDER_ID'));
  if (!screenshotFolder) {
    screenshotFolder = getOrCreateFolder(rootFolder, SCREENSHOT_FOLDER_NAME);
    props.setProperty('TUT_SCREENSHOT_FOLDER_ID', screenshotFolder.getId());
  }

  let topicFolder = getFolderByIdSafe(props.getProperty('TUT_DEC_JAN_FOLDER_ID'));
  if (!topicFolder) {
    topicFolder = getOrCreateFolder(DriveApp.getRootFolder(), TOPIC_SHEETS_FOLDER_NAME);
    props.setProperty('TUT_DEC_JAN_FOLDER_ID', topicFolder.getId());
  }

  let masterSs = null;
  const cachedMasterId = props.getProperty('TUT_MASTER_SHEET_ID');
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
    props.setProperty('TUT_MASTER_SHEET_ID', masterSs.getId());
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
  return String(name || 'Tuition').replace(/[\\/:*?"<>|]/g, '-').trim().substring(0, 120);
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
  return sanitizeFileName('Tuition - ' + monthPrefix + ' - ' + cleanTopic);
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

function classifyTuitionSection(topicName, explicitSec) {
  const s = String(explicitSec || '').toLowerCase().trim();
  if (s === 's1' || s === 's2') return s;
  const n = String(topicName || '').toLowerCase();
  if (/\bs2\b/.test(n) || n.indexOf('gxest204') !== -1 || n.indexOf('programming in c') !== -1) {
    return 's2';
  }
  return 's1';
}

function extractTuitionTopicItems(reg) {
  if (Array.isArray(reg.topic_items) && reg.topic_items.length > 0) {
    return reg.topic_items;
  }
  if (Array.isArray(reg.topic_names) && reg.topic_names.length > 0) {
    return reg.topic_names.map(function (tName) {
      return {
        topic_name: String(tName || 'General'),
        section: classifyTuitionSection(tName, ''),
        dates: String(reg.selected_dates || ''),
        package_label: String(reg.package_label || ''),
        section_fee: Number(reg.total_payable || 0)
      };
    });
  }
  return [{
    topic_name: String(reg.topic_name || 'General'),
    section: classifyTuitionSection(reg.topic_name, ''),
    dates: String(reg.selected_dates || ''),
    package_label: String(reg.package_label || ''),
    section_fee: Number(reg.total_payable || 0)
  }];
}

function ensureSectionSpreadsheet(topicFolder, sectionKey) {
  const sec = String(sectionKey || '').toLowerCase() === 's2' ? 's2' : 's1';
  const cleanName = sec === 's2' ? S2_SHEET_NAME : S1_SHEET_NAME;
  const props = PropertiesService.getScriptProperties();
  const propKey = 'TUT_SEC_ID_' + sec;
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
  const def = ss.getSheetByName('Sheet1');
  if (def && ss.getSheets().length > 1 && def.getLastRow() === 0) {
    ss.deleteSheet(def);
  }
  props.setProperty(propKey, ss.getId());
  return { name: cleanName, id: ss.getId(), url: ss.getUrl() };
}

function ensureTopicSpreadsheet(topicFolder, topicName, selectedDates, fallbackDate) {
  return ensureSectionSpreadsheet(topicFolder, classifyTuitionSection(topicName, ''));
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
  return file.getUrl();
}

function hasRegId(sheet, regId) {
  const lastRow = sheet.getLastRow();
  const lastCol = sheet.getLastColumn();
  if (lastRow <= 1 || lastCol <= 0) return false;
  const headerRow = sheet.getRange(1, 1, 1, lastCol).getValues()[0].map(function (h) { return String(h || '').trim(); });
  const idColIdx = headerRow.indexOf('Registration ID');
  const targetCol = idColIdx !== -1 ? (idColIdx + 1) : 1;
  const ids = sheet.getRange(2, targetCol, lastRow - 1, 1).getValues();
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
  const lastCol = sheet.getLastColumn();
  if (lastRow <= 1 || lastCol <= 0) return false;
  const headerRow = sheet.getRange(1, 1, 1, lastCol).getValues()[0].map(function (h) { return String(h || '').trim(); });
  const idColIdx = headerRow.indexOf('Registration ID');
  const statusColIdx = headerRow.indexOf('Status');
  if (statusColIdx === -1) return false;
  const idCol = idColIdx !== -1 ? (idColIdx + 1) : 1;
  const statusCol = statusColIdx + 1;
  const ids = sheet.getRange(2, idCol, lastRow - 1, 1).getValues();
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
