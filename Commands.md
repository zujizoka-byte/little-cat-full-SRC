1. Assign voice-acting file to video

php artisan video:assign-voice-acting --prefix="Stories/littlefox/L2/Magic Marker（73）" --dry-run

2. Upload file remove logo to S3

php artisan vietnix:upload:folder "storage/app/public/Stories/littlefox/L2/Single Stories(67)" "Stories/littlefox/L2/Single Stories(67)/"

3. Remove logo

 php artisan video:remove-logo --vietnix --prefix="Stories/littlefox/L2/Single Stories(67)/" --from=9

4. Convert to shadowing

 php artisan video:s3-demucs-voice-acting \
  --vietnix \
  --prefix="storage/app/public/Stories/littlefox/L2/Magic Marker（73）" \
  --disk=vietnix \
  --model=htdemucs \


php artisan video:s3-demucs-voice-acting \
  --vietnix \
  --prefix="Stories/littlefox/L1/Single Stories （68）/" \ 
  --disk=vietnix \
  --model=htdemucs \
  --force

artisan video:s3-demucs-voice-acting \               
  --vietnix \
  --prefix="Stories/littlefox/L1/L1 Where Am I （20）/" \ 
  --disk=vietnix \
  --model=htdemucs \
  --force

