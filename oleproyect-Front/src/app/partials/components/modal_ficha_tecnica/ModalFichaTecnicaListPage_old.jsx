import React, { useRef, useEffect, useState } from "react";
import { Button as ButtonDev } from "devextreme-react";
import HtmlEditorComponent from "../../../components/HtmlEditorComponent";
import { TextBox } from 'devextreme-react/text-box';
import ModalFichaTecnica01 from "./ModalFichaTecnica01";
const ModalFichaTecnicaListPage = ({ idProducto, dataRowEditNew, agregarFichaTecnica }) => {
  const [activeTab, setActiveTab] = useState(0);

  const formData = useRef({
    titulos: ['', '', ''],
    contenidos: ['', '', '']
  });

  const editorMethodsRef = useRef([null, null, null]);
  const textRefs = [useRef(null), useRef(null), useRef(null)];

  const handleTabChange = (tabNumber) => {
    setActiveTab(tabNumber);
  };

  const handleTitleChange = (index, value) => {
    formData.current.titulos[index] = value;
  };

  const handleContentChange = (index, value) => {
    formData.current.contenidos[index] = value;
  };

  const registerEditorMethods = (index, methods) => {
    editorMethodsRef.current[index] = methods;
  };

  const handleSave = () => {
    const params = {
      id_producto: idProducto,
      titulo1: formData.current.titulos[0],
      titulo2: formData.current.titulos[1],
      titulo3: formData.current.titulos[2],
      editorValue1: editorMethodsRef.current[0]?.getEditorContent() || '',
      editorValue2: editorMethodsRef.current[1]?.getEditorContent() || '',
      editorValue3: editorMethodsRef.current[2]?.getEditorContent() || '',
    };
    agregarFichaTecnica(params);
  };

  useEffect(() => {
    if (dataRowEditNew && Object.keys(dataRowEditNew).length !== 0) {
      formData.current = {
        titulos: [
          dataRowEditNew[0]?.titulo || '',
          dataRowEditNew[1]?.titulo || '',
          dataRowEditNew[2]?.titulo || ''
        ],
        contenidos: [
          dataRowEditNew[0]?.descripcion || '',
          dataRowEditNew[1]?.descripcion || '',
          dataRowEditNew[2]?.descripcion || ''
        ]
      };

      [0, 1, 2].forEach(index => {
        if (textRefs[index].current) {
          textRefs[index].current.instance.option('value', formData.current.titulos[index]);
        }
      });
    }
  }, [dataRowEditNew]);

  return (
    <div style={{ margin: "2rem" }} className="mt-1">
      <div className="clsAlinearFichaTecnica">
        <ul className="nav nav-tabs" role="tablist">
          {[0, 1, 2].map((tabNumber) => (
            <li key={tabNumber} className="nav-item">
              <button
                type="button"
                role="tab"
                className={`nav-link ${activeTab === tabNumber ? 'active' : ''}`}
                onClick={() => handleTabChange(tabNumber)}
              >
                Ficha {tabNumber + 1}
              </button>
            </li>
          ))}
        </ul>

        <ButtonDev
          icon="save"
          type="default"
          hint="Grabar"
          onClick={handleSave}
          useSubmitBehavior
        />
      </div>

      <div className="tab-content">
        {[0, 1, 2].map(index => (
          <div
            key={index}
            className={`tab-pane ${activeTab === index ? 'active' : ''}`}
            style={{ display: activeTab === index ? 'block' : 'none' }}
            role="tabpanel"
          >
            <h6 className="mt-4">
              <TextBox
                ref={textRefs[index]}
                defaultValue={formData.current.titulos[index]}
                placeholder="Título"
                label="Título"
                stylingMode="filled"
                labelMode="floating"
                showClearButton
                onValueChanged={(e) => handleTitleChange(index, e.value)}
              />
            </h6>
            <HtmlEditorComponent
              registerEditorMethods={(methods) => registerEditorMethods(index, methods)}
              onValueChanged={(value) => handleContentChange(index, value)}
              dataRowEditNew={dataRowEditNew?.[index]}
              editorIndex={index}
            />
          </div>
        ))}


        <ModalFichaTecnica01 />
      </div>
    </div>
  );
};

export default ModalFichaTecnicaListPage;