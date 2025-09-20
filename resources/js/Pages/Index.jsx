export default function Main() {
    return (
        <>
        <main className='min-h-screen bg-[#8C0605]'>
            <header className="inline-flex text-white font-dela mt-[45px]">
                <nav className="text-[40px] [text-shadow:_-1px_-1px_0_#000,_1px_-1px_0_#000,_-1px_1px_0_#000,_1px_1px_0_#000] ml-[150px]">WPlace</nav>
                <nav className="text-[24px] ml-[405px]">Главная</nav>
                <nav className="text-[24px] ml-[178px]">Пользовательский интерфейс</nav>
                <nav className="text-[24px] ml-[178px]">Личный кабинет</nav>
            </header>

            <div className="mt-[50px] ml-[88px] inline-flex">
                <section className="w-[1120px] h-[710px] bg-[#FFFFFF]  rounded-[15px] opacity-60">
                    <div className="w-[400px] h-[250px] bg-black mt-[64px] ml-[360px] rounded-[5px] stroke-black text-[64px] text-white pt-[78px] pl-[28px] "> Монитор</div>
                    <section className="inline-flex ml-[63px] mt-[130px]">
                        <div className="w-[300px] h-[187px] bg-black rounded-[5px] text-white text-[36px]" >Клавиатура</div>
                        <div className="w-[300px] h-[187px] ml-[47px] bg-black rounded-[5px] text-white text-[36px]">Мышка</div>
                        <div className="w-[300px] h-[187px] ml-[47px]  bg-black rounded-[5px] text-white text-[36px] py-auto px-auto">Наушники</div>
                    </section>
                 </section>

                <section className="w-[574px] h-[710px] ml-[50px] bg-[#380000] rounded-[15px] opacity-60"></section>
            </div>
        </main>
        </>
    )
}