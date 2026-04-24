 
    const url = 'https://pavelbacktrazabilidad.qzz.io/api/v1/lotes';

    //funcion que barre las paginas y las junta en un solo array
    async function getData() {
        let pages = [];
        for (let i = 1; i <= 4; i++) {
            const response = await fetch(`${url}?page=${i}`);
            const data = await response.json();

            pages.push(...data.data);
        }
        return pages;
    }
    getData();


 