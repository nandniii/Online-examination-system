<script type="text/javascript" >
    function preventBack(){window.history.forward();}
    setTimeout("preventBack()", 0);
    window.onunload=function(){null};
</script>


<?php 
    $examId = $_GET['id'];
    $selExam = $conn->query("SELECT * FROM exam_tbl WHERE exam_id='$examId' ")->fetch(PDO::FETCH_ASSOC);
    $selExamTimeLimit = $selExam['exam_time_limit'];
    $exDisplayLimit = $selExam['exam_questionlimit_display'];
?>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$studentId = $_SESSION['student_id'] ?? '';
?>



<div class="app-main__outer">
<div class="app-main__inner">
    <div class="col-md-12">
         <div class="app-page-title">
                <div class="page-title-wrapper">
                    <div class="page-title-heading">
                        <div>
                            <?php echo $selExam['exam_title']; ?>
                            <div class="page-title-subheading">
                              <?php echo $selExam['exam_description']; ?>
                            </div>
                        </div>
                    </div>
                    <div class="page-title-actions mr-5" style="font-size: 20px;">
                        <form name="cd">
                          <input type="hidden" name="" id="timeExamLimit" value="<?php echo $selExamTimeLimit; ?>">
                          <label>Remaining Time : </label>
                          <input style="border:none;background-color: transparent;color:blue;font-size: 25px;" name="disp" type="text" class="clock" id="txt" value="00:00" size="5" readonly="true" />
                      </form> 
                    </div>   
                 </div>
            </div>  
    </div>

    <div class="col-md-12 p-0 mb-4">
        <form method="post" id="submitAnswerFrm">
        <input type="hidden" name="exam_id" id="exam_id" value="1">
<input type="hidden" id="student_id" value="<?php echo htmlspecialchars($_SESSION['student_id'] ?? ''); ?>">
<input type="hidden" name="examAction" id="examAction">

           <table class="align-middle mb-0 table table-borderless table-striped table-hover" id="tableList">
            <?php 
            $selQuest = $conn->query("SELECT * FROM exam_question_tbl WHERE exam_id='$examId' ORDER BY rand() LIMIT $exDisplayLimit ");
            if($selQuest->rowCount() > 0)
            {
                $i = 1;
                while ($selQuestRow = $selQuest->fetch(PDO::FETCH_ASSOC)) { ?>
                      <?php $questId = $selQuestRow['question_id']; ?>
                    <tr>
                        <td>
                            <p><b><?php echo $i++ ; ?> .) <?php echo $selQuestRow['exam_question']; ?></b></p>
                            <div class="col-md-4 float-left">
                              <div class="form-group pl-4 ">
                                <input name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $selQuestRow['exam_ch1']; ?>" class="form-check-input" type="radio" value="" id="invalidCheck" required >
                               
                                <label class="form-check-label" for="invalidCheck">
                                    <?php echo $selQuestRow['exam_ch1']; ?>
                                </label>
                              </div>  

                              <div class="form-group pl-4">
                                <input name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $selQuestRow['exam_ch2']; ?>" class="form-check-input" type="radio" value="" id="invalidCheck" required >
                               
                                <label class="form-check-label" for="invalidCheck">
                                    <?php echo $selQuestRow['exam_ch2']; ?>
                                </label>
                              </div>   
                            </div>
                            <div class="col-md-8 float-left">
                             <div class="form-group pl-4">
                                <input name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $selQuestRow['exam_ch3']; ?>" class="form-check-input" type="radio" value="" id="invalidCheck" required >
                               
                                <label class="form-check-label" for="invalidCheck">
                                    <?php echo $selQuestRow['exam_ch3']; ?>
                                </label>
                              </div>  

                              <div class="form-group pl-4">
                                <input name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $selQuestRow['exam_ch4']; ?>" class="form-check-input" type="radio" value="" id="invalidCheck" required >
                               
                                <label class="form-check-label" for="invalidCheck">
                                    <?php echo $selQuestRow['exam_ch4']; ?>
                                </label>
                              </div>   
                            </div>
                            </div>
                             

                        </td>
                    </tr>
                 
                <?php }
                ?>
                       <tr>
                             <td style="padding: 20px;">
                                 <button type="button" class="btn btn-xlg btn-warning p-3 pl-4 pr-4" id="resetExamFrm">Reset</button>
                                 <input name="submit" type="submit" value="Submit" class="btn btn-xlg btn-primary p-3 pl-4 pr-4 float-right" id="submitAnswerFrmBtn">
                             </td>
                         </tr>

                <?php
            }
            else
            { ?>
                <b>No question at this moment</b>
            <?php }
            ?>   
              </table>
         <!-- Hidden Video Element for Proctoring -->
         <video id="videoElement"
       autoplay
       playsinline
       width="320"
       height="240"
       style="visibility: hidden; position: absolute; left: -9999px;"></video>


            <!-- FaceMesh & TensorFlow Scripts -->
            <script src="https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh/face_mesh.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs"></script>
            <script src="https://cdn.jsdelivr.net/npm/@tensorflow-models/coco-ssd"></script>

            <script>
                const videoElement = document.getElementById('videoElement');
                let alertShown = false;
                let noFaceDetectedCount = 0;
                let switchWarningShown = false;
                let mobileWarningShown = false;
                let tabSwitchCount = 0;
                const noFaceThreshold = 5;

                const faceMesh = new FaceMesh({
                    locateFile: (file) => `https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh/${file}`
                });

                faceMesh.setOptions({
                    maxNumFaces: 5,
                    refineLandmarks: true,
                    minDetectionConfidence: 0.5,
                    minTrackingConfidence: 0.5
                });
                function getAverageGaze(landmarks) {
    const leftIris = landmarks[468];
    const leftEyeInner = landmarks[133];
    const leftEyeOuter = landmarks[33];

    const rightIris = landmarks[473];
    const rightEyeInner = landmarks[362];
    const rightEyeOuter = landmarks[263];

    const leftRatio = (leftIris.x - leftEyeInner.x) / (leftEyeOuter.x - leftEyeInner.x);
    const rightRatio = (rightEyeOuter.x - rightIris.x) / (rightEyeOuter.x - rightEyeInner.x);

    return (leftRatio + rightRatio) / 2;
}


                faceMesh.onResults(results => {
                    if (!results.multiFaceLandmarks || results.multiFaceLandmarks.length === 0) {
                        noFaceDetectedCount++;
                        if (noFaceDetectedCount >= noFaceThreshold) {
                            alert("⚠️ No face detected! Please return to your seat.");
                            logViolation("face_not_detected");
                            noFaceDetectedCount = 0;
                        }
                    } else {
                        noFaceDetectedCount = 0;
                    }

                    if (results.multiFaceLandmarks.length > 1) {
                        alert("⚠️ Multiple faces detected!");
                        logViolation("multiple_faces_detected");
                        document.getElementById("submitAnswerFrmBtn").click();
                    }

                    if (results.multiFaceLandmarks.length === 1) {
                     const landmarks = results.multiFaceLandmarks[0];
                     const gazeRatio = getAverageGaze(landmarks);

                    if ((gazeRatio < 0.25 || gazeRatio > 0.75) && !alertShown) {
                     alert("⚠️ Eye movement detected! Keep your eyes on the screen.");
                     logViolation("eye_movement");
                     alertShown = true;
                     setTimeout(() => alertShown = false, 10000);
                      }
                    }

                });

                const camera = new Camera(videoElement, {
                    onFrame: async () => await faceMesh.send({ image: videoElement }),
                    width: 640,
                    height: 480
                });
                camera.start();

                document.addEventListener('visibilitychange', () => {
                    if (document.hidden) {
                        tabSwitchCount++;
                        alert("⚠️ Tab switching is not allowed!");
                        logViolation("tab_switched");
                        if (tabSwitchCount >= 3) {
                            alert("⚠️ Too many tab switches. Auto-submitting.");
                            document.getElementById("submitAnswerFrmBtn").click();
                        }
                    }
                });

               

                document.addEventListener('keydown', e => {
                    if (e.key === 'PrintScreen' || (e.ctrlKey && e.key.toLowerCase() === 's')) {
                        alert("⚠️ Screenshot attempt detected!");
                        logViolation("screenshot_key");
                    }
                });

                async function detectPhone() {
                    const model = await cocoSsd.load();
                    setInterval(async () => {
                        const predictions = await model.detect(videoElement);
                        predictions.forEach(pred => {
                            if (pred.class === "cell phone" && pred.score > 0.3 && !mobileWarningShown) {
                                alert("⚠️ Mobile phone detected!");
                                logViolation("mobile_phone_detected");
                                mobileWarningShown = true;
                                setTimeout(() => mobileWarningShown = false, 10000);
                            }
                        });
                    }, 3000);
                }
                detectPhone();

                function logViolation(type) {
  const studentId = document.getElementById("student_id")?.value;
  const examId = document.getElementById("exam_id")?.value;

  if (!studentId || !examId) {
    console.error('Student ID or Exam ID missing');
    return;
  }

  fetch('/online-examination-system/users/adminpanel/admin/pages/log_violation.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `type=${encodeURIComponent(type)}&time=${encodeURIComponent(new Date().toISOString())}&student_id=${encodeURIComponent(studentId)}&exam_id=${encodeURIComponent(examId)}`
  })
  .then(res => res.text())
  .then(data => console.log('Server:', data))
  .catch(err => console.error('Error logging violation:', err));
}





                window.addEventListener("beforeunload", function (e) {
                    const confirmationMessage = "⚠️ Leaving the exam page is not allowed.";
                    (e || window.event).returnValue = confirmationMessage;
                    return confirmationMessage;
                });
            </script>



        </form>
        
    </div>
</div>
 
