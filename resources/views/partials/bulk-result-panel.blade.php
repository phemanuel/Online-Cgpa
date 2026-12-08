{{-- Include once in resources/views/layout/result-entry-admin.blade.php,
     OUTSIDE its existing selection form: @include('layout.partials.bulk-result-panel')
     Controller: ResultController::resultEntryAdmin provides $programmes, $allLevel.
--}}
<style>
.oys-bulk{--g:#23643a;--gd:#174a2a;--line:#dfe9e2;margin:22px 0;background:#fff;border:1px solid var(--line);border-radius:16px;overflow:hidden;box-shadow:0 8px 24px #183c240b;color:#283a2e}
.oys-bulk *{box-sizing:border-box}.oys-bulk .ob-head{padding:19px 22px;background:#f5faf6;border-bottom:1px solid var(--line)}
.oys-bulk .ob-head h3{font-size:17px;font-weight:800;margin:0 0 5px;color:var(--gd)}.oys-bulk .ob-head p{margin:0;font-size:12px;color:#6a776d;line-height:1.6}
.oys-bulk .ob-body{padding:22px}.oys-bulk .ob-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:15px}
.oys-bulk .ob-field{min-width:0}.oys-bulk .ob-field.wide{grid-column:1/-1}.oys-bulk label{font-size:12px;font-weight:700;color:#35483a;display:block;margin:0 0 7px}
.oys-bulk select,.oys-bulk input[type=file]{width:100%;border:1px solid #d5e3d8;border-radius:9px;min-height:43px;padding:9px 11px;background:#fff;color:#2c4031;font-size:12px}
.oys-bulk .ob-actions{display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-top:19px}
.oys-bulk .ob-btn{border:0;background:var(--g);color:white;border-radius:9px;padding:11px 16px;font-size:12px;font-weight:700;min-height:43px;cursor:pointer}
.oys-bulk .ob-btn.secondary{background:#eef5f0;color:var(--gd);border:1px solid #d6e6da}
.oys-bulk .ob-btn:disabled{opacity:.45;cursor:not-allowed}.oys-bulk .ob-status{font-size:12px;line-height:1.6;color:#697b6d;padding:10px 12px;border-radius:8px;background:#f6faf7;margin-top:15px}
.oys-bulk .ob-status.blocked{color:#8b2b25;background:#fff1ee}.oys-bulk .ob-upload{padding-top:18px;margin-top:20px;border-top:1px solid var(--line)}
.oys-bulk .ob-alert{margin-bottom:13px;padding:12px;border:1px solid #e6c7c3;border-radius:8px;background:#fff4f3;color:#872c27;font-size:12px}
@media(max-width:700px){.oys-bulk .ob-grid{grid-template-columns:1fr}.oys-bulk .ob-field.wide{grid-column:auto}.oys-bulk .ob-body{padding:17px}.oys-bulk .ob-actions{flex-direction:column;align-items:stretch}.oys-bulk .ob-btn{width:100%}}
</style>
<section class="oys-bulk" id="oysBulkResults" aria-labelledby="oysBulkHeading">
    <div class="ob-head">
        <h3 id="oysBulkHeading"><i class="fas fa-file-excel"></i> Bulk Result Entry</h3>
        <p>Download a student score sheet for one admission cohort and curriculum session. Once entries exist, bulk actions are locked.</p>
    </div>
    <div class="ob-body">
        @if($errors->has('file'))<div class="ob-alert">{{ $errors->first('file') }}</div>@endif
        <div class="ob-grid">
            <div class="ob-field wide"><label for="obProgramme">Programme</label>
                <select id="obProgramme" required><option value="">Select programme</option>
                    @foreach($programmes as $p)<option value="{{ $p->department }}">{{ $p->department }}</option>@endforeach
                </select>
            </div>
            <div class="ob-field"><label for="obYear">Student Admission Year</label>
                <select id="obYear" required><option value="">Select admission year</option>
                    @for($yr=(int)date('Y');$yr>=2018;$yr--)<option value="{{ $yr }}">{{ $yr }}</option>@endfor
                </select>
            </div>
            <div class="ob-field"><label for="obCurriculumSession">Curriculum Academic Session</label>
                <select id="obCurriculumSession" required><option value="">Select curriculum session</option>
                    @foreach(\App\Models\Course::query()->select('session1')->whereNotNull('session1')->distinct()->orderBy('session1','desc')->pluck('session1') as $cs)
                        <option value="{{ $cs }}">{{ $cs }}</option>
                    @endforeach
                </select>
            </div>
            <div class="ob-field"><label for="obLevel">Level</label>
                <select id="obLevel" required><option value="">Select level</option>
                    @foreach($allLevel as $lvl)<option value="{{ $lvl->level }}">{{ $lvl->level }}</option>@endforeach
                </select>
            </div>
            <div class="ob-field"><label for="obSemester">Semester</label>
                <select id="obSemester" required><option value="First">First</option><option value="Second">Second</option></select>
            </div>
        </div>
        <div id="obStatus" class="ob-status" role="status">Choose all fields to check availability.</div>
        <div class="ob-actions">
            <button type="button" class="ob-btn secondary" id="obCheck">Check Availability</button>
            <button type="button" class="ob-btn" id="obDownload" disabled><i class="fas fa-download"></i> Download Input Sheet</button>
        </div>
        <div class="ob-upload">
            <form id="obUploadForm" method="POST" action="{{ route('bulk-result.upload') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="programme"><input type="hidden" name="acad_session"><input type="hidden" name="curriculum_session">
                <input type="hidden" name="stdLevel"><input type="hidden" name="semester">
                <div class="ob-field"><label for="obFile">Upload Completed Excel Sheet (.xlsx)</label><input type="file" name="file" id="obFile" accept=".xlsx" required disabled></div>
                <div class="ob-actions"><button type="submit" class="ob-btn" id="obUpload" disabled><i class="fas fa-upload"></i> Upload Bulk Results</button></div>
            </form>
        </div>
    </div>
</section>
<script>
(function(){
  const root=document.getElementById('oysBulkResults'); if(!root)return;
  const field={programme:'obProgramme',acad_session:'obYear',curriculum_session:'obCurriculumSession',stdLevel:'obLevel',semester:'obSemester'};
  const status=root.querySelector('#obStatus'), download=root.querySelector('#obDownload'), upload=root.querySelector('#obUpload'), file=root.querySelector('#obFile');
  let available=false,checkedKey='';
  function params(){const data={};for(const [name,id] of Object.entries(field)){data[name]=root.querySelector('#'+id).value;}return data;}
  function key(data){return JSON.stringify(data)}
  function lock(message,blocked=false){available=false;download.disabled=true;upload.disabled=true;file.disabled=true;status.textContent=message;status.classList.toggle('blocked',blocked)}
  function fillUpload(data){const form=root.querySelector('#obUploadForm');Object.keys(field).forEach(name=>form.elements[name].value=data[name]);}
  async function check(){const data=params();if(Object.values(data).some(v=>!v)){lock('Complete all five selections first.');return;}
    lock('Checking result records and curriculum...');
    try {const response=await fetch(@json(route('bulk-result.status'))+'?'+new URLSearchParams(data),{credentials:'same-origin',headers:{'Accept':'application/json'}});
      const json=await response.json();if(!response.ok)throw new Error(json.message||Object.values(json.errors||{}).flat().join(' ')||'Availability check failed');
      available=!!json.available;checkedKey=key(data);status.textContent=json.message;status.classList.toggle('blocked',!available);
      download.disabled=!available;upload.disabled=!available;file.disabled=!available;fillUpload(data);
    }catch(e){lock(e.message||'Unable to check availability.',true)}
  }
  Object.values(field).forEach(id=>root.querySelector('#'+id).addEventListener('change',()=>{checkedKey='';lock('Selection changed. Check availability again.')}));
  root.querySelector('#obCheck').addEventListener('click',check);
  download.addEventListener('click',()=>{const data=params();if(!available||checkedKey!==key(data))return;window.location.assign(@json(route('bulk-result.download'))+'?'+new URLSearchParams(data));});
  root.querySelector('#obUploadForm').addEventListener('submit',function(e){const data=params();if(!available||checkedKey!==key(data)){e.preventDefault();return;}fillUpload(data);if(!window.confirm('Import all scores? This will create result records and disable future bulk uploads for this selection.'))e.preventDefault();});
})();
</script>
