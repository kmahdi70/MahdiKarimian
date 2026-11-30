/*
Simple Recorder JS
https://github.com/addpipe/simple-recorderjs-demo
https://blog.addpipe.com/using-recorder-js-to-capture-wav-audio-in-your-html5-web-site/
*/

URL = window.URL || window.webkitURL;

var gumStream; 						//stream from getUserMedia()
var rec; 							//Recorder.js object
var input; 							//MediaStreamAudioSourceNode we'll be recording
var FileName;
var MyBlob;

// shim for AudioContext when it's not avb. 
var AudioContext = window.AudioContext || window.webkitAudioContext;
var audioContext //audio context to help us record

var recordButton = document.getElementById("recordButton");
var stopButton = document.getElementById("stopButton");
// var pauseButton = document.getElementById("pauseButton");
//var animateButton = document.getElementById("animateButton");

//add events to those 2 buttons
recordButton.addEventListener("click", startRecording);
stopButton.addEventListener("click", stopRecording);
// pauseButton.addEventListener("click", pauseRecording);

function startRecording() {
	// console.log("recordButton clicked");

	/*
		Simple constraints object, for more advanced audio features see
		https://addpipe.com/blog/audio-constraints-getusermedia/
	*/
    
    var constraints = { audio: true, video:false }

	recordButton.disabled = true;
	stopButton.disabled = false;
	$('#recordButton').hide();
	$('#animateButton').fadeIn();

	/*
    	We're using the standard promise based getUserMedia() 
    	https://developer.mozilla.org/en-US/docs/Web/API/MediaDevices/getUserMedia
	*/

	navigator.mediaDevices.getUserMedia(constraints).then(function(stream) {
		// console.log("getUserMedia() success, stream created, initializing Recorder.js ...");

		/*
			create an audio context after getUserMedia is called
			sampleRate might change after getUserMedia is called, like it does on macOS when recording through AirPods
			the sampleRate defaults to the one set in your OS for your playback device

		*/
		audioContext = new AudioContext();

		//update the format 
		document.getElementById("formats").innerHTML="فرمت: "+audioContext.sampleRate/1000+"kHz"

		/*  assign to gumStream for later use  */
		gumStream = stream;
		
		/* use the stream */
		input = audioContext.createMediaStreamSource(stream);

		/* 
			Create the Recorder object and configure to record mono sound (1 channel)
			Recording 2 channels  will double the file size
		*/
		rec = new Recorder(input,{numChannels:1})

		//start the recording process
		rec.record()

		 // console.log("Recording started");

	}).catch(function(err) {
		console.log(err)
		alert("سیستم شما از ضبط صدا پشتیبانی نمیکند یا میکروفن متصل نشده");
    	recordButton.disabled = false;
    	stopButton.disabled = true;
	});
}

function stopRecording() {
	stopButton.disabled = true;
	recordButton.disabled = false;
	rec.stop();
	$('#stopButton').hide();
	$('#animateButton').fadeOut();
	gumStream.getAudioTracks()[0].stop();
	rec.exportWAV(createDownloadLink);
}
function createDownloadLink(blob) {
	MyBlob = blob;
	var url = URL.createObjectURL(blob);
	var au = document.createElement('audio');
	var li = document.createElement('li');
	var link = document.createElement('a');
	var time =  new Date();
	var filename = time.getFullYear()+'-'+time.getMonth()+'-'+time.getDate()+'_'+time.getHours()+'-'+time.getMinutes()+'-'+time.getSeconds();
	FileName = filename+'.wav';
	au.controls = true;
	au.src = url;
	link.href = url;
	link.download = filename+".wav"; //download forces the browser to donwload the file using the  filename
	link.innerHTML = "<i class='fa fa-save fa-lg fa-fw' data-bs-toggle='tooltip' title='ذخیره'></i>";
	li.appendChild(au);
	li.appendChild(document.createTextNode(filename+".wav "))
	li.appendChild(link);
	recordingsList.appendChild(li);
	Tooltip();
}