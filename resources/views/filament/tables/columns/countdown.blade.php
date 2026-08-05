<div
    x-data="{
        end: new Date('{{ $getState() }}').getTime(),
        text: '',
        timer: null,

        update() {
            let diff = this.end - Date.now();

            if (diff <= 0) {
                this.text = '00:00:00';
                clearInterval(this.timer);
                return;
            }

            let h = Math.floor(diff / 1000 / 60 / 60);
            let m = Math.floor(diff / 1000 / 60) % 60;
            let s = Math.floor(diff / 1000) % 60;

            this.text =
                String(h).padStart(2,'0') + ':' +
                String(m).padStart(2,'0') + ':' +
                String(s).padStart(2,'0');
        },

        init() {
            this.update();

            this.timer = setInterval(() => {
                this.update();
            },1000);
        }
    }"
>
    <span x-text="text"></span>
</div>